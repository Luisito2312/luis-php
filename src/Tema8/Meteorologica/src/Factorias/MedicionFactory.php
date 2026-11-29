<?php

namespace Meteorologica\Factorias;

use Meteorologica\Modelos\Medicion;

abstract class MedicionFactory {

    /**
     * Crea un objeto de tipo medicion a partir de un array de la base de datos
     * @param array $datos
     * @return Medicion
     */
    public static function crear(array $datos): Medicion
    {
        $medicion = new Medicion();

        if(isset($datos['identificador'])) {
            $medicion->setIdentificador((int) $datos['identificador']);
        }

        $medicion->setUbicacion((string) $datos['ubicacion']);
        $medicion->setTipo($datos['tipo']);
        $medicion->setValor((float) $datos['valor']);
        $medicion->setFecha((string) $datos['fercha']);
        $medicion->setHora((string) $datos['hora']);

        return $medicion;
    }
}