<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductShopLedgerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_shop_ledger', function (Blueprint $table) {
            $table->id('ledger_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('product_in');
            $table->integer('product_out');
            $table->integer('previous_qty');
            $table->integer('current_qty');
            $table->unsignedBigInteger('shop_id');
            $table->unsignedBigInteger('inventory_ledger_id');
            $table->string('type');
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
        Schema::dropIfExists('product_shop_ledger');
    }
}
