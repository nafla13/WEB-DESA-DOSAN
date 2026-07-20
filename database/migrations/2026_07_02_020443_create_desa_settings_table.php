<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desa_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->comment('Setting key e.g. visi, misi, sejarah');
            $table->longText('value')->nullable()->comment('Setting value (JSON or plain text)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desa_settings');
    }
};
