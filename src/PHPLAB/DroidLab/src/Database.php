<?php

declare(strict_types=1);

final class Database
{
    private static ?Database $instancia = null;
    private \PDO $conexion;

    private function __construct()
    {
        $dsn = getenv('CODEBREAK_DSN');
        $user = getenv('CODEBREAK_DB_USER');
        $password = getenv('CODEBREAK_DB_PASSWORD');

        $this->conexion = new \PDO($dsn, $user, $password);
    }

    public static function obtenerInstancia(): self
    {
        if(self::$instancia == null):
            self::$instancia = new self();
        endif;

        return self::$instancia;
    }

    public function obtenerConexion(): \PDO
    {
        return $this->conexion;
    }



}