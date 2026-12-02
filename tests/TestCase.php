<?php

namespace Tests;

use App\Support\BusinessContext;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // La migración crea el negocio «principal» con todos los datos anteriores. Las pruebas
        // trabajan en ese contexto, igual que una petición pública normal.
        if (class_exists(\App\Models\MembershipPlan::class) && Schema::hasTable('membership_plans')) {
            $this->seed(\Database\Seeders\MembershipPlanSeeder::class);
        }
        BusinessContext::set(BusinessContext::resolveDefault());
    }

    protected function tearDown(): void
    {
        BusinessContext::reset();

        parent::tearDown();
    }
}
