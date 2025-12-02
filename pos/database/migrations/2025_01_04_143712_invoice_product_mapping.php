<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class InvoiceProductMapping extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
{
    Schema::create('invoice_product_mapping', function (Blueprint $table) {
        $table->id();
        $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Assuming a products table exists
        $table->decimal('price', 15, 2);
        $table->decimal('discounted_price', 15, 2)->nullable();
        $table->integer('qty');
        $table->decimal('total_price', 15, 2);
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('invoice_product_mapping');
}

}
