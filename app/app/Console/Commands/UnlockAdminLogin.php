<?php

namespace App\Console\Commands;

use App\Support\LoginThrottle;
use Illuminate\Console\Command;

/**
 * Operator recovery for the accepted account-lockout trade-off. Five wrong
 * passwords block the account for a minute; this clears the bucket so the real
 * admin does not have to wait out an attack-driven lockout.
 */
class UnlockAdminLogin extends Command
{
    protected $signature = 'admin:unlock-login {email : The admin email whose bucket should be cleared}';

    protected $description = 'Clear the failed-login throttle bucket for an admin email';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $cleared = LoginThrottle::clearForEmail($email);

        if ($cleared === 0) {
            $this->warn("No login throttle bucket was active for {$email}.");

            return self::SUCCESS;
        }

        $this->info("Cleared {$cleared} login throttle bucket(s) for {$email}.");

        return self::SUCCESS;
    }
}
