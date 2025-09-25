<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudioStaffsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studio_staffs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('studio_id')->unsigned();
            $table->foreign('studio_id')->references('id')->on('studios')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->enum('position', [
                'owner',
                'director',
                'co-owner',
                'competition director',
                'teacher',
                'office stuff',
            ]);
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
        Schema::dropIfExists('studio_staffs');
    }
}
