<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRealStatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('real_states', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('price')->nullable();
            $table->string('location')->nullable();
            $table->string('image')->nullable();
            $table->string('property_type')->nullable();
            $table->decimal('size', 10, 2)->nullable();
            $table->year('completion_year')->nullable();
            $table->unsignedTinyInteger('bedroom')->default(0);
            $table->unsignedTinyInteger('bathroom')->default(0);
            $table->unsignedTinyInteger('balcony')->default(0);
            $table->string('lift')->nullable();
            $table->string('parking')->nullable();
            $table->string('purpose')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->boolean('status')->default(true);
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
        Schema::dropIfExists('real_states');
    }
}
