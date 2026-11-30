<?php

declare(strict_types=1);

final class Robot 
{
    public private(set) ?int $idRobot;
    public readonly string $codigo;
    public string $nombre {
        get => $this->nombre;
        set {
            if(trim($value) === ''):
                throw new \InvalidArgumentException("El nombre no puede estar vacio o contener solo espacios");
            else:
                $this->nombre = $value;
            endif;
        }
    }

    public Modelo $modelo;
    public EstadoRobot $estado = EstadoRobot::OPERATIVO {
        set(EstadoRobot|string $value){
            $this->estado = is_string($value) ? EstadoRobot::from($value) : $value;
        }
    }

    // Constructor
    public function __construct(string $codigo, string $nombre, Modelo $modelo, EstadoRobot $estado = EstadoRobot::OPERATIVO, ?int $id = null)
    {
        $this->codigo = $codigo;
        $this->modelo = $modelo;
        $this->estado = $estado;
        $this->idRobot = $id;
        $this->nombre = $nombre;
        
    }

    public function setIdRobot(int $id): void
    {
        $this->idRobot = $id;
    }

    public function setCodigo(string $codigo): void
    {
        $this->codigo = $codigo;
    }

}