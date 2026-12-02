<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\BusinessContext;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Throwable;

/** Crea (o actualiza) al usuario principal que administra todos los negocios. */
class CreateRootUser extends Command
{
    protected $signature = 'root:create
                            {--name= : Nombre del usuario root}
                            {--email= : Correo con el que ingresa}
                            {--password= : Contraseña del usuario root}';

    protected $description = 'Crea o actualiza el usuario root que registra los negocios';

    public function handle(): int
    {
        $name = $this->option('name') ?: env('ROOT_NAME', 'Root');
        $email = (string) ($this->option('email') ?: config('business.root.email', 'root'));
        $password = (string) ($this->option('password') ?: config('business.root.password', 'root'));

        try {
            $root = BusinessContext::bypass(function () use ($name, $email, $password): User {
                $root = User::withoutGlobalScopes()->where('role', 'root')->first();
                if (! $root) {
                    $root = new User();
                }

                $root->forceFill([
                    'name' => (string) $name,
                    'email' => (string) $email,
                    'password' => Hash::make($password),
                    'role' => 'root',
                    'active' => true,
                    'business_id' => null,
                    'attention_mode' => 'citas',
                ])->save();

                return $root;
            });
        } catch (Throwable $e) {
            $this->error('No se pudo crear el usuario root: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Usuario root listo: '.$root->email);
        $this->line('Ingresa en '.route('login').' y registra negocios desde /root.');

        return self::SUCCESS;
    }
}
