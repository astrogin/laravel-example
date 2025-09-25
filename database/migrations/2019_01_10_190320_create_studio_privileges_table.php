<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudioPrivilegesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studio_privileges', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('studio_id')->unsigned();
            $table->foreign('studio_id')->references('id')->on('studios')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->integer('privilege_type_id')->unsigned();
            $table->foreign('privilege_type_id')->references('id')->on('privilege_types')
                ->onDelete('cascade')->onUpdate('cascade');
            $table->text('description')->nullable();
            $table->timestamp('expired_date')->nullable();
            $table->timestamps();

            $table->unique(['studio_id', 'privilege_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('studio_privileges');
    }
}
