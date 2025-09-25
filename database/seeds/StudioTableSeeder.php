<?php

use Illuminate\Database\Seeder;

class StudioTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Studio\DiscountType::insert([
            ['name' => 'voucher'],
            ['name' => 'certificate'],
            ['name' => 'rebate'],
        ]);

        \App\Models\Studio\PrivilegeType::insert([
            ['name' => 'free_entry'],
            ['name' => 'media_fee_opt_in'],
        ]);

        for ($i = 0; $i < 30; $i++) {
            $phone = new stdClass();
            $phone->type = 'cell_phone';
            $phone->phone = '+11111 1111 1111';
            $phone->position = 'owner';
            $phone2 = new stdClass();
            $phone2->type = 'cell_phone';
            $phone2->phone = '+11111 1111 1111';
            $phone2->position = 'owner';
            $studio = \App\Models\Studio\Studio::create([
                'user_id' => 2,
                'name' => 'Test studio',
                'email' => str_random() . '@example.com',
                'contacts' => [$phone, $phone2],
                'letter_code' => 'EN',
                'verified_at' => \Carbon\Carbon::now()->subYear(),
                'critiques_file_link' => 'https://s3.amazonaws.com/sq-videocritiques/Bob_Test_Studio_3209.zip'
            ]);

            $studio->addresses()->create([
                'address_id' => 1,
                'type' => 'delivery_location',
            ]);

            $studio->addresses()->create([
                'address_id' => 1,
                'type' => 'studio_location',
            ]);

            /*$studioBill = $studio->bill()->create([
                'amount' => 999999.99
            ]);*/

            $studio->discounts()->createMany([
                [
                    'discount_type_id' => 1,
                    'description' => ['id' => 1123],
                    'amount' => 9.99,
                    'expired_date' => \Carbon\Carbon::now()->addYear()
                ],
                [
                    'discount_type_id' => 1,
                    'description' => ['id' => 1124],
                    'amount' => 8.99,
                    'expired_date' => \Carbon\Carbon::now()->subYear()
                ],
                [
                    'discount_type_id' => 2,
                    'description' => ['description' => 'test description'],
                    'amount' => 7.99,
                    'expired_date' => \Carbon\Carbon::now()->addYear()
                ],
                [
                    'discount_type_id' => 2,
                    'description' => ['description' => 'test description'],
                    'amount' => 6.99,
                    'expired_date' => \Carbon\Carbon::now()->subYear()
                ],
                [
                    'discount_type_id' => 3,
                    'description' => ['minimum_to_apply' => 123],
                    'amount' => 17.99,
                    'expired_date' => \Carbon\Carbon::now()->addYear()
                ],
                [
                    'discount_type_id' => 3,
                    'description' => ['minimum_to_apply' => 123],
                    'amount' => 16.99,
                    'expired_date' => \Carbon\Carbon::now()->subYear()
                ],
            ]);

            $data = new stdClass();
            $data->free_solo = 'on';
            $data->free_small_group = 'on';
            $data->free_small_group = 'on';
            $data->expired_date = \Carbon\Carbon::now()->subYear();

            $media = new stdClass();
            $media->media_fee_opt_in = 'on';

            $studio->privileges()->createMany([
                [
                    'privilege_type_id' => 1,
                    'description' => $data,
                    'expired_date' => \Carbon\Carbon::now()->addYear()
                ],
                [
                    'privilege_type_id' => 2,
                    'description' => $media,
                    'expired_date' => \Carbon\Carbon::now()->subYear()
                ]
            ]);

            $studio->staff()->createMany([
                ['first_name' => 'test1', 'last_name' => 'owner', 'position' => 'owner', 'email' => 'ownqweer@qwe.qwe'],
                ['first_name' => 'test2', 'last_name' => 'co-owner', 'position' => 'co-owner', 'email' => 'ownqweer2@qwe.qwe'],
                ['first_name' => 'test3', 'last_name' => 'teacher', 'position' => 'teacher', 'email' => 'ownqweer3@qwe.qwe'],
            ]);
        }
    }
}
