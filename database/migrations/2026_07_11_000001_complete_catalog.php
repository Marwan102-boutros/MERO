<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (!Schema::hasColumn('pro_details', 'price')) {
            Schema::table('pro_details', fn ($t) => $t->decimal('price', 10, 2)->nullable());
        }
        if (!Schema::hasColumn('posts', 'p_cat')) {
            Schema::table('posts', fn ($t) => $t->string('p_cat')->nullable());
        }
    }

    // Preserve columns that may already have existed on older installations.
    public function down() {}
};
