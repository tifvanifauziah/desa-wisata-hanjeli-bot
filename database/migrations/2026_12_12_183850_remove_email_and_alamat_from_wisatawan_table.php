<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wisatawans', function (Blueprint $table) {
            $table->dropColumn(['email', 'alamat']);
        });
    }

    public function down(): void
    {
        Schema::table('wisatawans', function (Blueprint $table) {
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
        });
    }
};
