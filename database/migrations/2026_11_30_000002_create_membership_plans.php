<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('membership_plans')) {
            Schema::create('membership_plans', function (Blueprint $table): void {
                $table->id();
                $table->string('key', 40)->unique();
                $table->string('name');
                $table->string('tagline')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->string('price_unit', 30)->default('mes');
                $table->unsignedInteger('duration_days')->default(30);
                $table->json('modules')->nullable();
                $table->json('benefits')->nullable();
                $table->boolean('featured')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_plans');
    }
};
