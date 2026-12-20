<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('orders', function ($t) {
            $t->unsignedBigInteger('variant_id')->nullable();
            $t->boolean('stock_counted')->default(false);
            $t->timestamp('hidden_at')->nullable();
        });
        Schema::create('checkouts', function ($t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('session_id')->unique();
            $t->unsignedBigInteger('amount');
            $t->longText('items');
            $t->string('status')->default('pending');
            $t->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('checkouts');
        Schema::table('orders', fn ($t) => $t->dropColumn(['variant_id','stock_counted','hidden_at']));
    }
};
