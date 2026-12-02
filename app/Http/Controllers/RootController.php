<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\MembershipPlan;
use App\Models\User;
use App\Support\AuditLog;
use App\Support\BusinessContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/** Panel del usuario root: alta de negocios, URL/QR, membresía y vigencia. */
class RootController extends Controller
{
    public function index()
    {
        $businesses = BusinessContext::bypass(
            fn () => Business::query()->withCount('users')->orderBy('name')->get()
        );

        $plans = $this->plans();

        // Datos de las gráficas del panel root, con los mismos tonos del panel de negocios.
        $byDay = BusinessContext::bypass(fn () => Business::query()
            ->selectRaw('date(created_at) as day, count(*) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day'));

        $chartGrowth = collect(range(6, 0))->map(function (int $daysAgo) use ($byDay): array {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->locale('es')->isoFormat('ddd D'),
                'total' => (int) ($byDay[$date->toDateString()] ?? 0),
            ];
        });

        $chartPlans = $plans->map(fn (MembershipPlan $plan): array => [
            'label' => $plan->name,
            'total' => $businesses->where('membership_type', $plan->key)->count(),
        ])->filter(fn (array $row): bool => $row['total'] > 0)->values();

        $moduleUsage = collect(config('business.modules', []))
            ->map(fn (array $module, string $key): array => [
                'label' => $module['label'],
                'icon' => $module['icon'] ?? 'bi-grid',
                'total' => $businesses->filter(fn (Business $b) => in_array($key, $b->activeModules(), true))->count(),
            ])
            ->sortByDesc('total')
            ->take(4)
            ->values();

        $expiring = $businesses
            ->filter(fn (Business $b) => ! $b->isExpired() && $b->expires_at?->lte(now()->addDays(7)))
            ->sortBy('expires_at');

        return view('root.dashboard', [
            'businesses' => $businesses,
            'activeCount' => $businesses->filter(fn (Business $b) => $b->isAvailable())->count(),
            'expiredCount' => $businesses->filter(fn (Business $b) => $b->isExpired())->count(),
            'expiringCount' => $expiring->count(),
            'expiringSoon' => $expiring->take(5),
            'usersCount' => BusinessContext::bypass(fn () => User::whereNotNull('business_id')->count()),
            'chartGrowth' => $chartGrowth,
            'chartPlans' => $chartPlans,
            'moduleUsage' => $moduleUsage,
            'plans' => $plans,
            'membershipTypes' => $plans->pluck('name', 'key')->all(),
        ]);
    }

    public function memberships()
    {
        return view('root.memberships', [
            'plans' => $this->plans(),
            'modulesCatalog' => config('business.modules', []),
        ]);
    }

    public function membershipCreate()
    {
        return view('root.membership-form', [
            'plan' => new MembershipPlan(['is_active' => true, 'modules' => [], 'benefits' => []]),
            'modulesCatalog' => config('business.modules', []),
            'editing' => false,
        ]);
    }

    public function membershipStore(Request $request)
    {
        $validated = $this->validatePlan($request, true);
        MembershipPlan::create($validated);

        return redirect()->route('root.memberships.index')->with('success', 'Membresía creada.');
    }

    public function membershipEdit(MembershipPlan $plan)
    {
        return view('root.membership-form', [
            'plan' => $plan,
            'modulesCatalog' => config('business.modules', []),
            'editing' => true,
        ]);
    }

    public function membershipUpdate(Request $request, MembershipPlan $plan)
    {
        $plan->update($this->validatePlan($request, false, $plan));

        return redirect()->route('root.memberships.index')->with('success', 'Membresía actualizada.');
    }

    public function membershipDestroy(MembershipPlan $plan)
    {
        if (Business::query()->where('membership_type', $plan->key)->exists()) {
            return redirect()->route('root.memberships.index')
                ->with('error', 'No se puede eliminar: hay negocios con esta membresía.');
        }

        $plan->delete();

        return redirect()->route('root.memberships.index')->with('success', 'Membresía eliminada.');
    }

    public function create()
    {
        $plans = $this->plans();

        return view('root.business-form', [
            'business' => new Business([
                'membership_type' => $plans->first()?->key ?? 'basica',
                'modules' => $plans->first()?->moduleKeys() ?? [],
                'membership_days' => $plans->first()?->duration_days ?? 30,
            ]),
            'plans' => $plans,
            'modulesCatalog' => config('business.modules', []),
            'editing' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateBusiness($request, true);
        $data = $this->businessData($validated);

        $business = BusinessContext::bypass(function () use ($validated, $data): Business {
            return DB::transaction(function () use ($validated, $data): Business {
                $business = Business::create([
                    'name' => $validated['name'],
                    'slug' => $validated['slug'],
                    'data' => $data,
                    'membership_type' => $validated['membership_type'],
                    'modules' => $this->planModules($validated),
                    'membership_days' => (int) $validated['membership_days'],
                    'started_at' => now(),
                    'active' => true,
                    'notes' => $validated['notes'] ?? null,
                ]);

                $admin = User::create([
                    'name' => $validated['admin_name'],
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['admin_password']),
                    'role' => 'admin',
                    'active' => true,
                    'business_id' => $business->id,
                    'attention_mode' => 'citas',
                ]);

                $business->owner_user_id = $admin->id;
                $business->save();

                return $business;
            });
        });

        AuditLog::record('root.negocio_creado', $business);

        return redirect()->route('root.dashboard')
            ->with('success', 'Negocio creado. Comparte su URL o su QR para que los clientes reserven.');
    }

    public function edit(Business $business)
    {
        return view('root.business-form', [
            'business' => $business,
            'plans' => $this->plans(),
            'modulesCatalog' => config('business.modules', []),
            'editing' => true,
        ]);
    }

    public function update(Request $request, Business $business)
    {
        $validated = $this->validateBusiness($request, false, $business);

        BusinessContext::bypass(function () use ($business, $validated): void {
            $business->fill([
                'name' => $validated['name'],
                'slug' => $validated['slug'],
                'data' => $this->businessData($validated),
                'membership_type' => $validated['membership_type'],
                'modules' => $this->planModules($validated),
                'notes' => $validated['notes'] ?? null,
            ])->save();
        });

        AuditLog::record('root.negocio_actualizado', $business);

        return redirect()->route('root.dashboard')->with('success', 'Datos del negocio actualizados.');
    }

    public function renew(Request $request, Business $business)
    {
        $days = (int) $request->validate(['days' => ['required', 'integer', 'min:1', 'max:3650']])['days'];
        BusinessContext::bypass(function () use ($business, $days): void {
            $plan = $business->membershipPlan();
            $renewed = $business->renew($plan?->duration_days ?? $days);

            // Si el root pidió un plazo distinto al del plan, se respeta su pago.
            if ($days !== (int) ($plan?->duration_days ?? $days)) {
                $renewed->renew($days);
            }
        });
        AuditLog::record('root.membresia_renovada', $business, ['dias' => $days]);

        return redirect()->route('root.dashboard')->with('success', "Membresía renovada por {$days} días.");
    }

    public function toggle(Business $business)
    {
        BusinessContext::bypass(function () use ($business): void {
            $business->active = ! $business->active;
            $business->save();
        });
        AuditLog::record('root.negocio_estado', $business, ['activo' => $business->active]);

        return redirect()->route('root.dashboard')
            ->with('success', $business->active ? 'Negocio activado.' : 'Negocio desactivado: acceso y reservas bloqueados.');
    }

    private function validateBusiness(Request $request, bool $creating, ?Business $business = null): array
    {
        $slugRule = Rule::unique('businesses', 'slug');
        if (! $creating && $business !== null) {
            $slugRule->ignore($business->id);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => [
                'required', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::notIn((array) config('business.reserved_slugs', [])), $slugRule,
            ],
            'address' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:160'],
            'whatsapp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'hours_mon' => ['required', 'string', 'max:80'],
            'hours_tue' => ['required', 'string', 'max:80'],
            'hours_wed' => ['required', 'string', 'max:80'],
            'hours_thu' => ['required', 'string', 'max:80'],
            'hours_fri' => ['required', 'string', 'max:80'],
            'hours_sat' => ['required', 'string', 'max:80'],
            'hours_sun' => ['required', 'string', 'max:80'],
            'membership_type' => ['required', Rule::exists('membership_plans', 'key')->where('is_active', true)],
            'membership_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'admin_name' => [$creating ? 'required' : 'nullable', 'string', 'max:120'],
            'admin_email' => [$creating ? 'required' : 'nullable', 'email', 'max:160', Rule::unique('users', 'email')],
            'admin_password' => [$creating ? 'required' : 'nullable', 'string', 'min:8'],
        ], [
            'slug.regex' => 'La URL debe usar solo letras minúsculas, números y guiones (ej. barberia-centro).',
            'slug.not_in' => 'Esa URL está reservada para una página del sitio. Elige otro nombre.',
            'whatsapp.regex' => 'El WhatsApp debe tener solo números, con indicativo (ej. 573001234567).',
        ]);
    }

    private function validatePlan(Request $request, bool $creating, ?MembershipPlan $plan = null): array
    {
        $keyRule = Rule::unique('membership_plans', 'key');
        if (! $creating && $plan !== null) {
            $keyRule->ignore($plan->id);
        }

        $validated = $request->validate([
            'key' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $keyRule],
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'price' => ['required', 'numeric', 'min:0'],
            'price_unit' => ['required', 'string', 'max:30'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'modules' => ['required', 'array', 'min:1'],
            'modules.*' => ['string', Rule::in(array_keys((array) config('business.modules', [])))],
            'benefits' => ['nullable', 'string', 'max:4000'],
            'featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'key' => $validated['key'],
            'name' => $validated['name'],
            'tagline' => $validated['tagline'] ?? null,
            'price' => $validated['price'],
            'price_unit' => $validated['price_unit'],
            'duration_days' => (int) $validated['duration_days'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'modules' => array_values(array_unique($validated['modules'] ?? [])),
            'benefits' => array_values(array_filter(array_map('trim', explode("\n", $validated['benefits'] ?? '')))),
            'featured' => (bool) ($validated['featured'] ?? false),
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];
    }

    /** Planes activos creados por el root, en el orden en que se muestran. */
    private function plans()
    {
        return MembershipPlan::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    /** Al guardar el negocio se fijan los módulos del plan elegido; el root no los edita aquí. */
    private function planModules(array $validated): array
    {
        $plan = MembershipPlan::query()->where('key', $validated['membership_type'])->first();

        return $plan?->moduleKeys()
            ?? config('business.default_plan_modules.'.$validated['membership_type'], []);
    }

    private function businessData(array $validated): array
    {
        $keys = array_merge(
            ['address', 'city', 'phone', 'email', 'whatsapp'],
            array_map(fn (string $day) => 'hours_'.$day, array_keys(\App\Models\SiteSetting::DAYS))
        );

        $data = [];
        foreach ($keys as $key) {
            $data[$key] = trim((string) ($validated[$key] ?? ''));
        }
        $data['phone_link'] = '+'.ltrim(preg_replace('/\D+/', '', $data['phone']), '+');

        return $data;
    }
}
