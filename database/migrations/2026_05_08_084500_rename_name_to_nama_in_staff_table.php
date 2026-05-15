<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('staff') && Schema::hasColumn('staff', 'name') && !Schema::hasColumn('staff', 'nama')) {
            DB::statement('ALTER TABLE staff CHANGE `name` `nama` VARCHAR(50) NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('staff') && Schema::hasColumn('staff', 'nama') && !Schema::hasColumn('staff', 'name')) {
            DB::statement('ALTER TABLE staff CHANGE `nama` `name` VARCHAR(50) NOT NULL');
        }
    }
};
