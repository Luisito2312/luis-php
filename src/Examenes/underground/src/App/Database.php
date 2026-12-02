<?php

# Desarrollo Web en Entorno Servidor - 2DAWM
# NO DEBES MODIFICAR ESTE ARCHIVO EXCEPTO PARA AÑADIR LOS DATOS
# QUE FALTAN PARA LA CONEXIÓN A LA BASE DE DATOS

namespace Underground\App ;

use PDO;

class Database
{

    private const DB_USUARIO = "root" ;
    private const DB_CLAVE   = "root" ;

    private static ?Database $instancia = null;
    private PDO $pdo;

    private function __clone() { }
    private function __construct()
    {
        # completa según sea necesario
        $dsn = "mysqldb=underground" ;

        $this->pdo = new PDO($dsn, self::DB_USUARIO, self::DB_CLAVE, 
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
    }

    /**
     * @return \PDO
     */
    public static function obtenerInstancia(): \PDO
    {
        if (self::$instancia === null) {
            self::$instancia = new Database();
        }
        return self::$instancia->pdo;
    }
}
