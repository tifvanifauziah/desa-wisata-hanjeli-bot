
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisatawans', function (Blueprint $table) {
            $table->id('id_wisatawan');
            $table->string('nama');
            $table->string('email')->unique();
            $table->text('alamat');
            $table->string('telegram_chat_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisatawans');
    }
};
