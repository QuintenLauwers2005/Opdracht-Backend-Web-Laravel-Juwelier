<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->seedProduction();

            return;
        }

        // Admin user aanmaken (VERPLICHT volgens opdracht)
        $admin = new User([
            'name' => 'Admin',
            'email' => 'admin@ehb.be',
            'password' => bcrypt('Password!321'),
            'username' => 'admin',
            'about_me' => 'Beheerder van Juwelier Hendrickx',
        ]);
        $admin->is_admin = true; // niet mass-assignable, dus expliciet zetten
        $admin->email_verified_at = now();
        $admin->save();

        // Andere seeders aanroepen (demo-gebruikers en voorbeeldinhoud)
        $this->call([
            UserSeeder::class,
            JewelryCategorySeeder::class,
            JewelryProductSeeder::class,
            NewsSeeder::class,
            FaqSeeder::class,
        ]);
    }

    /**
     * Productie: geen demo-accounts met bekende wachtwoorden en geen
     * voorbeeldproducten. Enkel de hoofdbeheerder (gegevens uit .env),
     * de juwelencategorieën en de FAQ.
     */
    private function seedProduction(): void
    {
        $email = config('shop.owner_email');
        $password = config('shop.admin_initial_password');

        if (blank($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Zet een geldig SHOP_OWNER_EMAIL in .env voor je in productie seedt.');
        }

        if (blank($password) || strlen($password) < 12) {
            throw new RuntimeException(
                'Zet ADMIN_INITIAL_PASSWORD (minstens 12 tekens) in .env voor je in productie seedt. '
                .'Verwijder het daarna weer uit .env.'
            );
        }

        if (! User::where('email', $email)->exists()) {
            $admin = new User([
                'name' => 'Beheerder',
                'email' => $email,
                'password' => bcrypt($password),
                'username' => 'beheerder',
            ]);
            $admin->is_admin = true;
            $admin->email_verified_at = now();
            $admin->save();
        }

        $this->call([
            JewelryCategorySeeder::class,
            FaqSeeder::class,
        ]);
    }
}
