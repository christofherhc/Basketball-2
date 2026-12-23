<?php

// Sustituye la conexión de la aplicación solo en el proceso de pruebas.
class Database {
    public static function getConexion(): PDO {
        static $db;
        if ($db === null) {
            $db = new PDO('sqlite::memory:', null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $db->exec("CREATE TABLE equipos (id INTEGER PRIMARY KEY, nombre TEXT);
                CREATE TABLE jugadores (id INTEGER PRIMARY KEY, nombre TEXT,
                    numero INTEGER, posicion TEXT, equipo_id INTEGER);
                INSERT INTO equipos VALUES (1, 'Sur & Sol'), (2, 'Norte'), (3, 'Centro');
                INSERT INTO jugadores VALUES
                    (1, 'Zoe', 4, 'Base', 1),
                    (2, 'Bruno', 9, 'Alero', 2),
                    (3, 'Ana', 0, 'Base', 1);");
        }
        return $db;
    }
}
