<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('businesses')) {
            return;
        }

        if (! Schema::hasColumn('businesses', 'modules')) {
            Schema::table('businesses', function (Blueprint $table): void {
                $table->json('modules')->nullable()->after('membership_type');
            });
        }

        $defaults = config('business.default_plan_modules', []);
        foreach (DB::table('businesses')->select('id', 'membership_type')->get() as $business) {
            $modules = $defaults[$business->membership_type] ?? $defaults['basica'] ?? [];
            DB::table('businesses')->where('id', $business->id)->update(['modules' => json_encode($modules)]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('businesses') && Schema::hasColumn('businesses', 'modules')) {
            Schema::table('businesses', function (Blueprint $table): void {
                $table->dropColumn('modules');
            });
        }
    }
};
