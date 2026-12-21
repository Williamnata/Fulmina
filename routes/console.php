<?php
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('admin:criar {email}', function (string $email) {
    $senha = $this->secret('Senha (mínimo de 10 caracteres)');
    if (strlen((string) $senha) < 10) {
        return $this->error('Senha muito curta.');
    }
    User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => Hash::make($senha)]);
    $this->info('Administrador salvo.');
});
