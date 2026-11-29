<?php

namespace Meteorologica\Modelos;

enum TipoMedicion: string
{
    case TEMPERATURA = "temperatura";
    case HUMEDAD = "humedad";
    case PRESION = "presion";

    public function descripcion(): string
    {
        return match($this) {
            self::TEMPERATURA => "Temperatura",
            self::HUMEDAD => "Humedad",
            self::PRESION => "Presion atmosferica"
        };
    }

    public function unidad(): string
    {
        return match($this) {
            self::TEMPERATURA => "Cº",
            self::HUMEDAD => "%",
            self::PRESION => "hPa"
        };
    }
}