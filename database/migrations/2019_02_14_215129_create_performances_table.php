<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePerformancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('performances', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('studio_id')->unsigned()->nullable();
            $table->foreign('studio_id')->references('id')->on('studios')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('event_id')->unsigned()->nullable();
            $table->foreign('event_id')->references('id')->on('events')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('division_id')->unsigned()->nullable();
            $table->foreign('division_id')->references('id')->on('divisions')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('category_id')->unsigned()->nullable();
            $table->foreign('category_id')->references('id')->on('categories')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('title_id')->unsigned()->nullable();
            $table->foreign('title_id')->references('id')->on('titles')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('extra_time_id')->unsigned()->nullable();
            $table->foreign('extra_time_id')->references('id')->on('performance_extra_times')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->string('name')->nullable();
            $table->string('time')->nullable();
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
        Schema::dropIfExists('performances');
    }
}
