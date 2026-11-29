<?php

namespace Meteorologica\Config;

class Database 
{
    private const string DB_NAME = "meteorologica";
    private const string USER = "root";
    private const string PASS = "root";

    private static ?\PDO $pdo = null;
    private static ?Database $instancia = null;

    private function __construct()
    {
        try {
            $dsn = "mysql:host=db;dbname=" . self::DB_NAME . ";charset=utf8";

            self::$pdo = new \PDO($dsn, self::USER, self::PASS);
        } catch (\PDOException $pdoe) {
            throw new \RuntimeException("**ERROR: No se pudo establecer una conexión con la base de datos.");
        }
    }
    
    public static function conexion(): \PDO
    {
        if(self::$instancia === null) {
            self::$instancia = new Database();
        }

        return self::$pdo;
    }
}