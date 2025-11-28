<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // NOTE: This uses ->change() which requires the doctrine/dbal package to be installed.
        // If you get an error running this migration, run: composer require doctrine/dbal
        Schema::table('users', function (Blueprint $table) {
            $table->integer('saldo')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('saldo')->default(500000)->change();
        });
    }
};
