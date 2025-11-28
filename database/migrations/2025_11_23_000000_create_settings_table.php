<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed some default keys
        DB::table('settings')->insert([
            ['key' => 'wa_link', 'value' => ''],
            ['key' => 'qris_image', 'value' => ''],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('settings');
    }
};
