
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('Admin');
        });

        DB::table('users')
            ->where('email', 'keuanganHanjeli@gmail.com')
            ->update(['role' => 'Keuangan']);
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
}
};
