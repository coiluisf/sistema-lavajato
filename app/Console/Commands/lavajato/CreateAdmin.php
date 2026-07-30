<?php

namespace App\Console\Commands\lavajato;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'lavajato:create-admin {--name=} {--email=}';

    protected $description = 'Criar um usuário administrador';

    public function handle(): int
    {
        $this->info('Criando usuário administrador...');

        $name = $this->option('name') ?? $this->ask('Nome do administrador');
        $email = $this->option('email') ?? $this->ask('E-mail do administrador');
        $password = $this->secret('Senha (será solicitada novamente para confirmação)');
        $confirmPassword = $this->secret('Confirme a senha');

        if ($password !== $confirmPassword) {
            $this->error('Senhas não conferem!');

            return 1;
        }

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return 1;
        }

        try {
            DB::transaction(function () use ($name, $email, $password) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt($password),
                    'status' => 'active',
                ]);

                $user->assignRole('admin');

                $this->info("Administrador '{$name}' criado com sucesso!");
                $this->line("E-mail: {$email}");
                $this->line('Status: Ativo');
                $this->line('Cargo: Administrador');
            });

            return 0;
        } catch (\Exception $e) {
            $this->error('Erro ao criar administrador: '.$e->getMessage());

            return 1;
        }
    }
}
