<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudioAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studio_addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('address_id')->unsigned();
            $table->foreign('address_id')->references('id')->on('addresses')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('studio_id')->unsigned();
            $table->foreign('studio_id')->references('id')->on('studios')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->enum('type', ['studio_location', 'delivery_location']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('studio_addresses');
    }
}
