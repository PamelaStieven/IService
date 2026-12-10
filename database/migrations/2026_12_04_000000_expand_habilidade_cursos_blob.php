<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `habilidade` MODIFY `cursos` LONGBLOB NULL');
        }
    }

    public function down(): void
    {
        // Keep LONGBLOB on rollback to avoid truncating stored certificates.
    }
};
