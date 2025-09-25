<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('costs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('cost_name_id')->unsigned();
            $table->foreign('cost_name_id')->references('id')->on('cost_names')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->string('type')->nullable();
            $table->decimal('amount');
            $table->integer('costable_id')->nullable();
            $table->string('costable_type')->nullable();
            $table->timestamp('season')->nullable();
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
        Schema::dropIfExists('costs');
    }
}
