<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAboutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('abouts', function (Blueprint $table) {
        $table->id();
        $table->string('introduction');
        $table->text('vision')->nullable();
        $table->text('mission')->nullable();
        $table->string('image')->nullable();
        $table->string('title')->nullable();

        $table->string('offline_image')->nullable();
        $table->string('offline_course')->nullable();

        $table->string('online_image')->nullable();
        $table->string('online_course')->nullable();

        $table->string('record_image')->nullable();
        $table->string('record_classes')->nullable();

        $table->string('certificate_image')->nullable();
        $table->string('certification')->nullable();

        $table->boolean('status')->default(1);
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
        Schema::dropIfExists('abouts');
    }
}
