<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class HashLegacyPasswords extends Command
{
    protected $signature = 'auth:hash-legacy-passwords';

    protected $description = 'Hash any remaining plaintext login_pass values into the password column and clear login_pass';

    public function handle(): int
    {
        $users = User::query()
            ->whereNotNull('login_pass')
            ->where('login_pass', '!=', '')
            ->get();

        $updated = 0;

        foreach ($users as $user) {
            $user->password = Hash::make($user->login_pass);
            $user->login_pass = null;
            $user->password_upgraded_at = now();
            $user->save();
            $updated++;
        }

        $this->info("Hashed {$updated} legacy password(s).");

        $remaining = User::query()
            ->whereNotNull('login_pass')
            ->where('login_pass', '!=', '')
            ->count();

        if ($remaining > 0) {
            $this->warn("{$remaining} user(s) still have plaintext login_pass (likely empty values).");
            return self::FAILURE;
        }

        $this->info('No plaintext login_pass values remain. You can now set LEGACY_PLAINTEXT_FALLBACK=false.');
        return self::SUCCESS;
    }
}
