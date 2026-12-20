<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVariantImageToProDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('pro_details', function (Blueprint $table) {

            $table->string('variant_image')->nullable()->after('price');

        });
    }

    public function down()
    {
        Schema::table('pro_details', function (Blueprint $table) {

            $table->dropColumn('variant_image');

        });
    }
}