<?php

namespace Underground\App\Modelos;

Enum EstadoIncidencia: string
{
    case NOTIFICADA = "N";
    case INTERVENCION = "I";
    case RESUELTA = "R";

    /**
     * Funcion descripcion para sacar por texto cad una de los estados que puede tener una incidencia
     * Muy bine Luis, ves como no eres un inutil coño?
     * @return string
     */
    public function descripcion(): string
    {
        return match($this) {
            self::NOTIFICADA => "Notificada",
            self::INTERVENCION => "En intervención",
            self::RESUELTA => "Resuelta"
        };
    }

}