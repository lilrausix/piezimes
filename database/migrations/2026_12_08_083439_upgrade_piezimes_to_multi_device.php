<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rezerves kopijas
        DB::statement("CREATE TABLE lietotaji_backup AS SELECT * FROM lietotaji");
        DB::statement("CREATE TABLE piezimes_backup AS SELECT * FROM piezimes");

        // 2. Jaunās tabulas ierīcēm un vēsturei
        DB::statement("
            CREATE TABLE ierices (
                id INT AUTO_INCREMENT PRIMARY KEY,
                lietotajs_id INT NOT NULL,
                ierices_nosaukums VARCHAR(100) NOT NULL CHECK (LENGTH(TRIM(ierices_nosaukums)) > 0),
                pedeja_sinhronizacija TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (lietotajs_id) REFERENCES lietotaji(id) ON DELETE CASCADE
            )
        ");

        DB::statement("
            CREATE TABLE piezimju_vesture (
                id INT AUTO_INCREMENT PRIMARY KEY,
                piezime_id INT NOT NULL,
                ierice_id INT NULL,
                vecais_virsraksts VARCHAR(200) NOT NULL,
                vecais_teksts TEXT NOT NULL,
                versija INT NOT NULL CHECK (versija >= 1),
                saglabasanas_laiks TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (piezime_id) REFERENCES piezimes(id) ON DELETE CASCADE,
                FOREIGN KEY (ierice_id) REFERENCES ierices(id) ON DELETE SET NULL
            )
        ");

        // 3. Esošās tabulas paplašināšana (bez dzēšanas)
        DB::statement("
            ALTER TABLE piezimes
                ADD COLUMN ierice_id INT NULL,
                ADD COLUMN versija INT NOT NULL DEFAULT 1 CHECK (versija >= 1),
                ADD COLUMN ir_dzesta BOOLEAN NOT NULL DEFAULT FALSE,
                ADD FOREIGN KEY (ierice_id) REFERENCES ierices(id) ON DELETE SET NULL
        ");

        // 4. Veco datu migrācija
        DB::statement("
            INSERT INTO ierices (lietotajs_id, ierices_nosaukums)
            SELECT id, 'Sākotnējais telefons' FROM lietotaji
        ");

        DB::statement("
            UPDATE piezimes p
            JOIN ierices i ON p.lietotajs_id = i.lietotajs_id
            SET p.ierice_id = i.id
        ");

        DB::statement("
            INSERT INTO piezimju_vesture (piezime_id, ierice_id, vecais_virsraksts, vecais_teksts, versija, saglabasanas_laiks)
            SELECT id, ierice_id, virsraksts, teksts, versija, izveides_laiks
            FROM piezimes
        ");

        // Pievienojam arī otro ierīci testēšanai
        DB::statement("INSERT INTO ierices (lietotajs_id, ierices_nosaukums) VALUES (1, 'Portatīvais dators')");

        // 5. Indeksi
        DB::statement("CREATE INDEX idx_ierices_lietotajs ON ierices(lietotajs_id)");
        DB::statement("CREATE INDEX idx_vesture_piezime ON piezimju_vesture(piezime_id)");
    }

    public function down(): void
    {
        DB::statement("DROP TABLE IF EXISTS piezimju_vesture");
        DB::statement("DROP TABLE IF EXISTS ierices");
        DB::statement("DROP TABLE IF EXISTS piezimes_backup");
        DB::statement("DROP TABLE IF EXISTS lietotaji_backup");
    }
};
