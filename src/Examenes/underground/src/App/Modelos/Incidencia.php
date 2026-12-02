<?php

namespace Underground\App\Modelos;

class Incidencia
{
    // Atributos
    public private(set) ?int $idIncidencia = null;
    public readonly string $codigo;
    /**
     * Declaracion del atributo $descripcion, con un hook de propiedad para evitar que esté vacío
     * Ves? si es que se nota que sabes como funciona, y entiendes como formularlo, esta declaracion
     * tambien la tienes correcta, la que te esta costando es la del estado, buneo y la de critica en fin.
     * @var string
     */
    public string $descripcion {
        get => $this->descripcion;
        set { 
            if(trim($value) === ""):
                throw new \InvalidArgumentException("La descripcion no puede estar vacia");
            endif;
         }
    }
    public string $fecha;
    /**
     * Declaracion del atributo $gravedad con hook para que solamente se pueda asignar un valor entre 1 y 5 ambos incluidos
     * Muy bien Luis, este tambien esta de puta madre, que no es que sea sencillo, es que lo has estudiaod, que igual es sencillo
     * pero tu hace un año esto no lo podrias haber sacado, keep up the good work.
     * @var int
     */
    public int $gravedad {
        set { 
            if( $value < 1 || $value > 5 ):
                throw new \InvalidArgumentException("El valor de la gravedad tiene que estar comprendido entre 1 y 5");
            else:
                $this->gravedad = $value;
            endif;
         }
    }
    public Estacion $estacion;
    /**
     * Declaracion de $estado
     * Aquí nos queremos arrancar la cabeza si, pero sabes que tienes que utilizar, solo te hace falta refrescarte un poco la memoria coño
     * @var EstadoIncidencia
     */
    public private(set) EstadoIncidencia $estado = EstadoIncidencia::NOTIFICADA;
    // {
    //     set { 
    //         (EstadoIncidencia|string)? $value=tryfrom(EstadoIncidencia::NOTIFICADA) : $value;
    //     }
    // }

    // PIENSA COLEGA QUE LO HAS ESTUDIADO, sbes que tienes que utilizar el tryfrom, porque te suenay sabes que tienes que utilizar el (EstadoIncidencia|string)
    // Tambien sabes que $estado tiene que ser EstadoIncidencia::NOTIFICADA por defecto, solamente tienes que darle un poco al coco cojones, si es que te lo sabes
    // No me seas huevon.

    /**
     * Declaracion de booleano que indica si una incidencia es critica
     * Aquí no tengo muy claro si tengo que incirporar un hook
     * porque no tengo muy claro si tengo que añadirle un hook o no tio.
     * @var bool
     */
    public readonly bool $critica;
    // {
    //     set { 
    //         if(($value >= 4) && (!$this->estado = EstadoIncidencia::RESUELTA)):
    //             $this->critica = true;
    //         else:
    //             $this->critica = false;
    //         endif;
    //      }
    // }

    // Que cojones era una propiedad virtual, como cojones se definia, no era con static no? pero es que me suena que si que era con static
    // Al final te esta pasando como siempre, te quedas en puto blanco, venga, respira, y continua.

    /**
     * Constructor de la calse Incidencia
     * No me acuerdo si en este caso en concreto tenia que estar vacio, porque en el enunciado pone claramente
     * que el constructo recibe como parametros los parametros de ahi abajo, pero luego si sigues leyendo
     * te dice que tienes que implementarlo con aplicando los patrones de diseño Factory y Repository
     * y yo me acuerdo que el Factory servia para hidratar el objeto desde la base de datos, pero tenia que ser
     * con el constructor vacío, y no tengo tan claro si puedo hacer que el constructor reciba parametros, y luego esté vacío
     * pero encima luego se hidrate desde la clase Factory desde la base de datos.
     * @param string $codigo
     * @param string $descripcion
     * @param string $fecha
     * @param int $gravedad
     * @param Estacion $estacion
     * @param EstadoIncidencia $estado
     * @param mixed $idIncidencia
     */
    public function __construct(string $codigo, string $descripcion, string $fecha, int $gravedad, Estacion $estacion, EstadoIncidencia $estado=EstadoIncidencia::NOTIFICADA, ?int $idIncidencia= null )
    {    
    }

    /**
     * Funcion encargada de cambiar el estado de las incidencias
     * Esta funcion por lo menos sabes que está bien, no le des mas vueltas colega.
     * @throws \LogicException
     * @return void
     */
    public function avanzarEstado():void
    {
        if($this->estado = EstadoIncidencia::NOTIFICADA):
            $this->estado = EstadoIncidencia::INTERVENCION;
        elseif($this->estado = EstadoIncidencia::INTERVENCION):
            $this->estado = EstadoIncidencia::RESUELTA;
        else:
            throw new \LogicException("La incidencia ya esta resuelta");
        endif;
    }

}