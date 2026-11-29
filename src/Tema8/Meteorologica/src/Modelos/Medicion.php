<?php

namespace Meteorologica\Modelos;

class Medicion {
    // Atributos

    public readonly int $identificador;
    public private(set) string $ubicacion;
    public private(set) TipoMedicion $tipo;
    public private(set) float $valor;
    public private(set) string $fecha;
    public private(set) string $hora;

    public function __construct()
    {
    }

    public function setIdentificador(int $identificador) : void
    {
        $this->identificador = $identificador;
    }

    public function setUbicacion(string $ubicacion): void
    {
        if(trim($ubicacion) === ''):
            throw new \InvalidArgumentException("La ubicacion no puede estar vacia");
        endif;

        $this->ubicacion = $ubicacion;
    }

    public function setTipo(TipoMedicion|string $tipo) : void
    {
        $this->tipo = is_string($tipo) ? TipoMedicion::from($tipo) : $tipo;
    }

    public function setValor(float $valor): void
    {
        $this->valor = $valor;
    }

    public function setFecha(string $fecha): void
    {
        $this->fecha = $fecha;
    }

    public function setHora(string $hora): void
    {
        $this->hora = $hora;
    }

}