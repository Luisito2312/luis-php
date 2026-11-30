<?php

declare(strict_types=1);

class RobotFactory
{
    public function crear(array $datos): Robot
    {
        if(!in_array('estado', $datos)):
            throw new \InvalidArgumentException("El estado no es correcto");
        endif;

        $robot = new Robot(
        $robot->setIdRobot((int) $datos['idRobot']),
        $robot->setCodigo((string) $datos['codigo']),
        $robot->setNombre((string) $datos['nombre'])
        );
        
         
    }
}