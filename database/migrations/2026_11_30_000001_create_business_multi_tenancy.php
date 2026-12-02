<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 160);
            $table->string('slug', 160)->unique();
            $table->json('data')->nullable();
            $table->string('membership_type', 40)->default('basica');
            $table->unsignedInteger('membership_days')->default(30);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('owner_user_id')->nullable();
            $table->timestamps();
        });

        $default = config('sitio', []);
        $businessData = [];
        foreach (\App\Models\SiteSetting::BUSINESS_KEYS as $key) {
            if (array_key_exists($key, $default)) {
                $businessData[$key] = $default[$key];
            }
        }

        $defaultId = DB::table('businesses')->insertGetId([
            'name' => (string) config('sitio.brand_name', 'Una Barberia Muy Chimbita'),
            'slug' => (string) config('business.default_slug', 'principal'),
            'data' => json_encode($businessData),
            'membership_type' => 'premium',
            'membership_days' => 3650,
            'started_at' => now(),
            'expires_at' => now()->addDays(3650),
            'active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ((array) config('business.tenant_tables', []) as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'business_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table): void {
                $table->unsignedBigInteger('business_id')->nullable()->after('id')->index();
            });

            DB::table($tableName)->update(['business_id' => $defaultId]);
        }

        // Un correo, WhatsApp o cliente puede repetirse entre negocios, pero no dentro de uno.
        // La numeración de turnos se reinicia por día Y por negocio.
        Schema::table('turn_sequences', function (Blueprint $table): void {
            $table->dropPrimary();
            $table->unique(['business_id', 'turn_date'], 'turn_sequences_business_date_unique');
        });
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['email']);
            $table->unique(['business_id', 'email']);
        });
        Schema::table('whatsapp_conversations', function (Blueprint $table): void {
            $table->dropUnique(['jid']);
            $table->dropUnique(['phone']);
            $table->unique(['business_id', 'jid']);
            $table->unique(['business_id', 'phone']);
        });
        Schema::table('guest_visitors', function (Blueprint $table): void {
            $table->dropUnique(['verified_phone']);
            $table->unique(['business_id', 'verified_phone']);
        });
        Schema::table('survey_questions', function (Blueprint $table): void {
            $table->dropUnique(['key']);
            $table->unique(['business_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::table('turn_sequences', function (Blueprint $table): void {
            $table->dropUnique('turn_sequences_business_date_unique');
            $table->primary('turn_date');
        });
        Schema::table('survey_questions', function (Blueprint $table): void {
            $table->dropUnique(['business_id', 'key']);
            $table->unique(['key']);
        });
        Schema::table('guest_visitors', function (Blueprint $table): void {
            $table->dropUnique(['business_id', 'verified_phone']);
            $table->unique(['verified_phone']);
        });
        Schema::table('whatsapp_conversations', function (Blueprint $table): void {
            $table->dropUnique(['business_id', 'jid']);
            $table->dropUnique(['business_id', 'phone']);
            $table->unique(['jid']);
            $table->unique(['phone']);
        });
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['business_id', 'email']);
            $table->unique(['email']);
        });

        foreach ((array) config('business.tenant_tables', []) as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'business_id')) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn('business_id'));
            }
        }

        Schema::dropIfExists('businesses');
    }
};
