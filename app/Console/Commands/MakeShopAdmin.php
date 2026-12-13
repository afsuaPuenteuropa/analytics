<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'shop:make-admin')]
class MakeShopAdmin extends Command
{
    protected $signature = 'shop:make-admin {email : Email address of the registered user}';

    protected $description = 'Grant Filament admin panel access to an existing user';

    public function handle(): int
    {
        $email = mb_strtolower((string) $this->argument('email'));
        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user === null) {
            $this->error("No account is registered with the email [{$email}].");

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();

        $this->info("Admin panel access granted to {$user->email}.");

        return self::SUCCESS;
    }
}
