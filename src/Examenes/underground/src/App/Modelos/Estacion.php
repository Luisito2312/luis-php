<?php

namespace Underground\App\Modelos;

class Estacion
{
    // Atributos
    public readonly int $idEstacion;
    public string $estacion;
    public string $linea;

    /**
     * Constructor de la clase Estacion
     * @param int $idEstacion
     * @param string $estacion
     * @param string $linea
     */
    public function __construct(int $idEstacion, string $estacion, string $linea)
    {
        $this->idEstacion = $idEstacion;
        $this->estacion = $estacion;
        $this->linea = $linea;
    }
}