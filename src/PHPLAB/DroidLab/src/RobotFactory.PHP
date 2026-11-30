<?php

declare(strict_types=1);

class RobotFactory
{
    public static function crear(array $datos): Robot
    {
        // Comprobar que los campos obligatorios estan definidos
        if(!isset($datos['estado'], $datos['nombre'])):
            throw new \InvalidArgumentException("El estado no es correcto");
        endif;

        // Convertir el estado si viene en el array a EstadoRobot
        if(isset($datos['estado'])):
            $estado = $datos['estado'] instanceof EstadoRobot
            ? $datos['estado'] : EstadoRobot::from((string) $datos['estado']);

            if($estado === null):
                throw new \InvalidArgumentException("El estado no puede estar vacio");
            endif;
        else:
            $estado = EstadoRobot::OPERATIVO;
        endif;

        // Construye el objeto modelo 
        if(isset($datos['modelo']) && $datos['modelo'] instanceof Modelo):
            $modelo = $datos['modelo'];
        else:
            $modelo = new Modelo(
                (int) ($datos['idModelo'] ?? 0),
                (string) ($datos['nombreModelo'] ?? $datos['modeloNombre'] ?? 'Desconocido'),
                (string) $datos['fabricante'] ?? 'Desconocido'
            );
        endif;

        // Obtengo el idRobot si existe 
        $id = isset($datos['idRobot']) ? (int) $datos['idRobot'] : null;

        // Llamamos al constructor del robot y le pasamos los parametros en orden exacto
        return new Robot(
            (string) $datos['codigo'],
            (string) $datos['nombre'],
            $modelo,
            $estado,
            $id
        );
        
         
    }
}