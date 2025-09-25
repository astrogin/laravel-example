<?php

use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Role::insert([
            ['name' => 'admin'],
            ['name' => 'viewer'],
            ['name' => 'data_entry'],
            ['name' => 'supervisor'],
            ['name' => 'user'],
        ]);
    }
}
