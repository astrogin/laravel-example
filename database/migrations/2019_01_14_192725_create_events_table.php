<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('events', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('event_manager_id')->unsigned();
            $table->foreign('event_manager_id')->references('id')->on('event_managers')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->string('location_name')->nullable();
            $table->integer('student_solos_count')->default(0);
            $table->integer('finals')->default(0);
            $table->integer('max_performances_count')->default(0);
            $table->string('start_date');
            $table->string('end_date');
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
        Schema::dropIfExists('events');
    }
}
