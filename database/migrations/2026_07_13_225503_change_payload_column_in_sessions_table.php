<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class ChangePayloadColumnInSessionsTable extends Migration
{
    public function up()
    {
        if (DB::getDriverName() !== 'mysql') return;
        DB::statement(
            'ALTER TABLE sessions MODIFY payload LONGTEXT NOT NULL'
        );
    }

    public function down()
    {
        if (DB::getDriverName() !== 'mysql') return;
        DB::statement(
            'ALTER TABLE sessions MODIFY payload TEXT NOT NULL'
        );
    }
}