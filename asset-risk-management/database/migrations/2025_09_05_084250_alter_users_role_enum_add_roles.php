<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Allow old value 'dinas' temporarily
        $superset = "ENUM('admin','dinas','dinas_user','dinas_verifikator','auditor','service_desk')";
        \DB::statement("ALTER TABLE users MODIFY COLUMN role $superset NOT NULL DEFAULT 'dinas_user'");

        // Step 2: Migrate old data to new value
        \DB::statement("UPDATE users SET role = 'dinas_user' WHERE role = 'dinas'");

        // Step 3: Tighten enum to final set (without 'dinas')
        $final = "ENUM('admin','dinas_user','dinas_verifikator','auditor','service_desk')";
        \DB::statement("ALTER TABLE users MODIFY COLUMN role $final NOT NULL DEFAULT 'dinas_user'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to legacy enum
        $legacy = "ENUM('admin','dinas')";
        // Map back any new roles to 'dinas' to satisfy legacy enum
        \DB::statement("UPDATE users SET role = 'dinas' WHERE role IN ('dinas_user','dinas_verifikator','auditor','service_desk')");
        \DB::statement("ALTER TABLE users MODIFY COLUMN role $legacy NOT NULL DEFAULT 'dinas'");
    }
};
