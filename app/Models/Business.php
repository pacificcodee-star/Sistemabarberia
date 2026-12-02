<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\BusinessContext;
use Carbon\CarbonInterface;

/**
 * Negocio dado de alta por el usuario root. Dueño de su URL pública, su QR,
 * su membresía y de todos los datos aislados de los demás negocios.
 */
class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'data',
        'membership_type',
        'modules',
        'membership_days',
        'started_at',
        'expires_at',
        'active',
        'notes',
        'owner_user_id',
    ];

    protected $hidden = [];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'modules' => 'array',
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'active' => 'boolean',
            'membership_days' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $business): void {
            // El root elige la URL: el nombre puede cambiar sin romper el enlace ni el QR ya impresos.
            if (empty($business->slug)) {
                $business->slug = \Illuminate\Support\Str::slug((string) $business->name, '-');
            }
            if ($business->membership_days !== null && $business->started_at !== null && $business->expires_at === null) {
                $business->expires_at = $business->started_at->copy()->addDays((int) $business->membership_days);
            }
        });

        static::saved(fn () => \App\Support\PublicContentVersion::changed());
        static::deleted(fn () => \App\Support\PublicContentVersion::changed());
    }

    public function owner(): ?User
    {
        return $this->belongsTo(User::class, 'owner_user_id')->first();
    }

    public function users(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(User::class);
    }

    public function siteSetting(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(SiteSetting::class);
    }

    /** La membresía venció o el root desactivó el negocio. */
    public function isExpired(): bool
    {
        if (! $this->active) {
            return true;
        }

        return $this->expires_at !== null && $this->expires_at->lt(now());
    }

    public function isAvailable(): bool
    {
        return ! $this->isExpired();
    }

    public function membershipLabel(): string
    {
        return $this->membershipPlan()?->name
            ?? config('business.membership_types.'.$this->membership_type, (string) $this->membership_type);
    }

    public function membershipPlan(): ?MembershipPlan
    {
        if ($this->membership_type === null || $this->membership_type === '') {
            return null;
        }

        static $plans = null;
        if ($plans === null) {
            $plans = BusinessContext::bypass(
                fn () => MembershipPlan::query()->get()->keyBy('key')
            );
        }

        return $plans->get($this->membership_type);
    }

    /** @return list<string> */
    public function activeModules(): array
    {
        $modules = $this->modules;
        if (is_string($modules)) {
            $decoded = json_decode($modules, true);
            $modules = is_array($decoded) ? $decoded : [];
        }

        if (! is_array($modules) || $modules === []) {
            $modules = $this->membershipPlan()?->moduleKeys()
                ?? config('business.default_plan_modules.'.$this->membership_type, []);
        }

        return array_values(array_unique(array_filter(
            array_map('strval', $modules),
            static fn (string $key): bool => array_key_exists($key, config('business.modules', []))
        )));
    }

    public function hasModule(string $module): bool
    {
        return in_array($module, $this->activeModules(), true);
    }

    public function publicUrl(): string
    {
        return url('/'.$this->slug);
    }

    public function qrUrl(): string
    {
        return route('business.qr', $this);
    }

    /** Solo los datos editables del negocio, sin los textos fijos de config/sitio.php. */
    public function businessOnlyData(): array
    {
        $data = is_array($this->data) ? $this->data : [];

        return array_filter(
            $data,
            fn ($value, $key) => in_array($key, SiteSetting::BUSINESS_KEYS, true) || str_ends_with((string) $key, '_path'),
            ARRAY_FILTER_USE_BOTH
        );
    }

    /** Datos del negocio que el root registró, listos para las páginas públicas. */
    public function publicData(): array
    {
        return array_merge(config('sitio', []), [
            'brand_name' => $this->name,
            'name' => $this->name,
        ], $this->businessOnlyData());
    }

    /** Renueva la membresía desde la fecha actual o desde el vencimiento aún vigente. */
    public function renew(int $days): self
    {
        $days = max(1, $days);
        $from = $this->expires_at instanceof CarbonInterface && $this->expires_at->isFuture()
            ? $this->expires_at->copy()
            : now();

        $this->started_at = $from->copy();
        $this->membership_days = $days;
        $this->expires_at = $from->addDays($days);
        $this->active = true;
        $this->save();

        return $this;
    }
}
