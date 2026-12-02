<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('client_phone', 30)->nullable()->after('client_name');
            $table->string('client_phone_normalized', 10)->nullable()->after('client_phone')->index();
        });

        // Las ventas generadas desde citas y turnos ya tienen el celular en la reserva vinculada.
        foreach (['appointments', 'turns'] as $reservationTable) {
            DB::table($reservationTable)->select('sale_id', 'client_phone')
                ->whereNotNull('sale_id')->whereNotNull('client_phone')
                ->orderBy('sale_id')->chunk(500, function ($rows) {
                    foreach ($rows as $row) {
                        $normalized = \App\Models\GuestVisitor::normalizePhone((string) $row->client_phone);
                        DB::table('sales')->where('id', $row->sale_id)->update([
                            'client_phone' => $row->client_phone,
                            'client_phone_normalized' => $normalized,
                        ]);
                    }
                });
        }
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex(['client_phone_normalized']);
            $table->dropColumn(['client_phone', 'client_phone_normalized']);
        });
    }
};
