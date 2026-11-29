<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('operator')->after('email')->index();
        });

        // Backfill: ambil role dari Spatie untuk user yang sudah ada
        DB::statement('
            UPDATE users u
            LEFT JOIN model_has_roles mhr ON mhr.model_id = u.id AND mhr.model_type = ?
            LEFT JOIN roles r ON r.id = mhr.role_id
            SET u.role = COALESCE(r.name, "operator")
        ', [\App\Models\User::class]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};