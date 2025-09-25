<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = \App\Models\User::create([
            'first_name' => 'test',
            'last_name' => 'test',
            'middle_name' => 'test',
            'username' => 'test@example.com',
            'banned' => false,
            'password' => bcrypt(1234),
        ]);

        $user2 = \App\Models\User::create([
            'first_name' => 'test',
            'last_name' => 'test',
            'middle_name' => 'test',
            'username' => 'tester@example.com',
            'banned' => false,
            'password' => bcrypt(1234),
        ]);

        $user2->roles()->attach(5);

        $user->roles()->attach([1, 2, 3, 4]);
    }
}
