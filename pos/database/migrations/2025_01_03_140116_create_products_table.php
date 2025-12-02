<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('product_name');
        $table->unsignedBigInteger('category_id'); // Fixed type
        $table->decimal('qty', 8, 2); // Specified precision
        $table->decimal('cost_price', 10, 2); // Specified precision
        $table->decimal('sale_price', 10, 2); // Specified precision
        $table->timestamps();

        // Foreign key constraint
        $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
