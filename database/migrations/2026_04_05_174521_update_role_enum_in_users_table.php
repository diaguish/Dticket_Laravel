<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Passer en VARCHAR pour lever la contrainte enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'collaborateur'");

        // 2. Mettre à jour les données
        DB::statement("UPDATE users SET role = 'collaborateur' WHERE role = 'collaborateur'");
        DB::statement("UPDATE users SET role = 'client' WHERE role = 'client'");

        // 3. Remettre en ENUM avec les nouvelles valeurs
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'client', 'collaborateur') NOT NULL DEFAULT 'collaborateur'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'collaborateur'");
        DB::statement("UPDATE users SET role = 'collaborateur' WHERE role = 'collaborateur'");
        DB::statement("UPDATE users SET role = 'client' WHERE role = 'client'");
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'client', 'collaborateur') NOT NULL DEFAULT 'collaborateur'");
    }
};
