<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShops extends Migration
{
   public function up()
{
    Schema::create('shops', function (Blueprint $table) {
        $table->id(); // auto-incrementing ID
        $table->string('name');
        $table->string('address');
        $table->string('phone');
        $table->string('email');
        $table->string('website');
        $table->string('logo');
        $table->timestamps(); // created_at and updated_at
    });
}

public function down()
{
    Schema::dropIfExists('shops');
}

}
