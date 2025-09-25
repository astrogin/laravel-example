<?php

use Illuminate\Database\Seeder;

class PaymentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $payment = App\Models\Payment\Payment::create([
            'studio_id' => 1,
            'system_type' => 'credit_card',
            'payment_type' => 'cart_payment',
            'status' => 'completed',
            'description' => 'Studio Test studio pay for performances (ids - [1])',
            'amount' => 280,
            'created_at' => \Carbon\Carbon::now()->subDay(),
        ]);

        $payment->performances()->attach(1);
    }
}
