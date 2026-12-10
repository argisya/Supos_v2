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

        // Backfill kompatibel PostgreSQL & MySQL
        DB::statement("
            UPDATE users
            SET role = COALESCE((
                SELECT r.name
                FROM model_has_roles mhr
                JOIN roles r ON r.id = mhr.role_id
                WHERE mhr.model_id = users.id
                  AND mhr.model_type = ?
                LIMIT 1
            ), 'operator')
        ", [\App\Models\User::class]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};