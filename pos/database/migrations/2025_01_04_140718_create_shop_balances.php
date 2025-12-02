<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShopBalances extends Migration
{
   public function up()
{
    Schema::create('shop_balances', function (Blueprint $table) {
        $table->id('shop_balance_id'); // custom ID
        $table->foreignId('shop_id')->constrained('shops'); // foreign key referencing shops
        $table->decimal('balance', 15, 2); // decimal for balance
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('shop_balances');
}

}
