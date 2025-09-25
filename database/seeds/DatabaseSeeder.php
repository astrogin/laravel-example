<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AddressTableSeeder::class,
            RolesTableSeeder::class,
            UsersTableSeeder::class,
            EmailTableSeeder::class,
            StudioTableSeeder::class,
            StudentTableSeeder::class,
            EventTableSeeder::class,
            EmailTemplateSeeder::class,
            CategoryTableSeeder::class,
            PerformanceClassTableSeeder::class,
            DivisionTableSeeder::class,
            TitleTableSeeder::class,
            ParticipantTableSeeder::class,
            PerformanceExtraTimeSeeder::class,
            PerformanceTableSeeder::class,
            CartTableSeeder::class,
            CostTableSeeder::class,
            ContentTableSeeder::class,
            PaymentTableSeeder::class,
        ]);
    }
}
