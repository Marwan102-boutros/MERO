<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVariantImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('variant_images', function (Blueprint $table) {
        $table->id();

        $table->unsignedBigInteger('product_id');
        $table->unsignedBigInteger('color_id');

        $table->string('image');
        $table->unsignedInteger('sort_order')->default(0);

        $table->timestamps();

        $table->foreign('product_id')
            ->references('id')
            ->on('products')
            ->onDelete('cascade');

        $table->foreign('color_id')
            ->references('id')
            ->on('colors')
            ->onDelete('cascade');

        $table->index(['product_id', 'color_id']);
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
{
    Schema::dropIfExists('variant_images');
}
}
