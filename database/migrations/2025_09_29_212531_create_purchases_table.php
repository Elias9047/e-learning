<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();   
            $table->unsignedBigInteger('student_id')->nullable(); 
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->unsignedBigInteger('net_office_id')->nullable();
            $table->string('institute')->nullable();
            $table->unsignedBigInteger('item_id')->nullable();  
            $table->decimal('item_price', 10, 2)->default(0);  
            $table->tinyInteger('status')->default(0);  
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
        Schema::dropIfExists('purchases');
    }
}
