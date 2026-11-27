<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Creates (or resets) an admin login for the panel at /admin.
 *   php artisan sildel:admin sildel@sildel.pt                 (generates a strong password and prints it once)
 *   echo 'secret' | php artisan sildel:admin x@y.pt --stdin   (reads the password from standard input)
 */
class MakeAdmin extends Command
{
    protected $signature = 'sildel:admin {email} {--name=Sildel Admin} {--stdin : Read the password from standard input}';

    protected $description = 'Create or reset an admin user for the admin panel';

    public function handle(): int
    {
        $email = mb_strtolower(trim((string) $this->argument('email')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('That is not a valid e-mail address.');

            return self::FAILURE;
        }

        $password = $this->option('stdin') ? trim((string) stream_get_contents(STDIN)) : Str::password(20, symbols: false);

        if (mb_strlen($password) < 12) {
            $this->error('The password must be at least 12 characters.');

            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(['email' => $email], [
            'name' => (string) $this->option('name'),
            'password' => $password,
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->info("Admin ready: $email");
        if (! $this->option('stdin')) {
            $this->line("Password: $password");
        }

        return self::SUCCESS;
    }
}
