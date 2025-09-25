<?php

use Illuminate\Database\Seeder;

class EmailTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\EmailType::insert([
            ['name' => 'work'],
            ['name' => 'home'],
        ]);

        \App\Models\Email::insert([
            ['user_id' => 1, 'email_type_id' => 1, 'email' => 'testWork@example.com', 'confirmed' => true],
            ['user_id' => 1, 'email_type_id' => 2, 'email' => 'testHome@example.com', 'confirmed' => true]
        ]);
    }
}
