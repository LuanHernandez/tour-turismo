<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Use apenas em ambiente local ou de testes.');
        }

        $email = $this->command->ask(
            'E-mail do administrador',
            'admin@tour-turismo.test'
        );

        $password = $this->command->secret('Senha temporária');

        Validator::make(
            ['email' => $email, 'password' => $password],
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string', 'min:8'],
            ]
        )->validate();

        $user = User::firstOrNew(['email' => $email]);

        if ($user->exists) {
            $this->command->warn('Esse usuário já existe.');
            return;
        }

        $user->forceFill([
            'name' => 'Administrador de teste',
            'password' => Hash::make($password),
            'must_change_password' => true,
        ])->save();

        $this->command->info('Administrador criado.');
    }
}