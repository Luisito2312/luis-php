<?php

declare(strict_types=1);

final class RobotRepository
{
    private \PDO $conexion;

    public function __construct()
    {
        $this->conexion = Database::obtenerInstancia()->obtenerConexion();
    }


    public function obtenerTodos()
    {
        $sql = "SELECT r.idRobot, r.codigo, r.nombre, r.estado,
                m.modelo, m.nombre AS nombreModelo, m.fabricante
                FROM robot r
                INNER JOIN modelo m ON r.idModelo = m.idModelo;";
        
        $stmt = $this->conexion->prepare($sql);
        $filas = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $robots = [];
        foreach($filas as $fila):
            $robots[] = RobotFactory::crear($fila);
        endforeach;

        return $robots;
    }
}