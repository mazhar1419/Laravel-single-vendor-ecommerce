<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShopLedgers extends Migration
{
   public function up()
{
    Schema::create('shop_ledgers', function (Blueprint $table) {
        $table->id('shop_ledger_id'); // custom ID
        $table->foreignId('shop_id')->constrained('shops'); // foreign key referencing shops
        $table->decimal('opening_balance', 15, 2); // decimal for balance
        $table->decimal('closing_balance', 15, 2);
        $table->string('type'); // Type of ledger (e.g., "debit", "credit")
        $table->foreignId('user_id')->constrained('users'); // foreign key referencing users
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('shop_ledgers');
}

}
