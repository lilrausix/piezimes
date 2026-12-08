<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE TABLE lietotaji (
                id INT AUTO_INCREMENT PRIMARY KEY,
                vards VARCHAR(100) NOT NULL CHECK (LENGTH(TRIM(vards)) > 0),
                epasts VARCHAR(255) UNIQUE NOT NULL,
                izveides_laiks TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            )
        ");

        DB::statement("
            CREATE TABLE piezimes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                lietotajs_id INT NOT NULL,
                virsraksts VARCHAR(200) NOT NULL DEFAULT 'Bez virsraksta',
                teksts TEXT NOT NULL,
                izveides_laiks TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                labosanas_laiks TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (lietotajs_id) REFERENCES lietotaji(id) ON DELETE CASCADE,
                CHECK (labosanas_laiks >= izveides_laiks)
            )
        ");

        DB::statement("INSERT INTO lietotaji (vards, epasts) VALUES ('Jānis Bērziņš', 'janis@piemers.lv')");
        DB::statement("
            INSERT INTO piezimes (lietotajs_id, virsraksts, teksts) VALUES
            (1, 'Iepirkumu saraksts', 'Piens, maize, olas'),
            (1, 'Idejas projektam', 'Izveidot offline piezīmju lietotni')
        ");
    }

    public function down(): void
    {
        DB::statement("DROP TABLE IF EXISTS piezimes");
        DB::statement("DROP TABLE IF EXISTS lietotaji");
    }
};
