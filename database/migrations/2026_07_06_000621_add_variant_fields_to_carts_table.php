<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVariantFieldsToCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('carts', function (Blueprint $table) {
        $table->string('variant_id')->nullable();
        $table->string('size')->nullable();
        $table->string('color')->nullable();
    });
}

public function down()
{
    Schema::table('carts', function (Blueprint $table) {
        $table->dropColumn(['variant_id', 'size', 'color']);
    });
}
}
