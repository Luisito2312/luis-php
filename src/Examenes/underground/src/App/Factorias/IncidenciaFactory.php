<?php

namespace Underground\App\Factorias;

use Underground\App\Modelos\Incidencia;

abstract class IncidenciaFactory
{
    /**
     * Funcion para hidratar el constructor de la clase incidencia desde la base de datos
     * Sigo sin tener claro si tengo que dejar el constructor de Incidencias vacio
     * pero creo que lo voy a dejar como lo tengo, que reciba los parametros en el constructor 
     * pero que se quede vacio y no haga nada, pero por lo que sea me da la sensacion de que no es la manera correcta
     * @param array $datos
     * @return Incidencia
     */
    public function crear(array $datos): Incidencia
    {

        // Comprobacion de que estadoIncidencia esta declarada
        if(isset($datos['estadoIncidencia'])):

        endif;

        // Comprobacion de que estacion esta declarada
        if(isset($datos['estacion'])):
        
        endif;

        return new Incidencia(
            (string) $datos['codigo'],
            (string) $datos['descripcion'],
            (string) $datos['fecha'],
            (int) $datos['gravedad'],
            $datos['estacion'],
            $datos['estadoIncidencia'],
            $datos['idIncidencia']
        );

    }
}