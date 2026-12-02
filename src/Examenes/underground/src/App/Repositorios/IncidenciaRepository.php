<?php

namespace Underground\App\Repositorios;

use Underground\App\Database;
use Underground\App\Modelos\EstadoIncidencia;
use Underground\App\Modelos\Incidencia;

class IncidenciaRepository
{

private \PDO $pdo;

    /**
     * Funcion para recuperar la conexion a la base de datos
     * Que terrible tio, esto seguro que por lo menos me hubiera subido alguna decima
     * pero me da la impresion de qu eel examen esta suspenso igual, porque no funciona la aplicacion
     * y el index es que se me ha olvidado como se hacia
     * @param \PDO $conexion
     * @return void
     */
    public function conexion(\PDO $conexion)
    {

    }

    /**
     * Funcion para listar las incidencias
     * @return array
     */
    public function listar(int $idEstacion): array
    {
        $incidencias = [];
        $stmt = $this->pdo->query("SELECT * FROM incidencia WHERE idEstacion = :idEstacion");
        $stmt->execute([
            ":idEstacion" => $idEstacion
        ]);

        $incidencias = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $incidencias;
    }

    /**
     * Funcion para editar el estado de la incidencia
     * Sabes perfectamente que la funcion tira por ahi, pero no tengo ni idea de qué narices tengo que hacer
     * para que pueda cambiar el estado de la incidencia con la funcion de la clase incidencia de avanzarEstado(). Pero casi tío
     * No esoty seguro de si tendria que pasar el objeto entero para editarlo, pero es que ya te digo, estoy un poco perdido en esta funcion
     * @param int $id
     * @param EstadoIncidencia $estado
     * @return void
     */
    public function editar(int $id, EstadoIncidencia $estado): void
    {
        $estadoNuevo = 
        $sql = "UPDATE incidencia SET estado = :estado WHERE idIncidencia = :id;";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ":estado" => "",
            ":id" => $id
        ]);
    }

    /**
     * Funcion para añadir una nueva incidencia
     * Sé que la funcion de normal funcioanría así, igualmente sé perfectamente que no va a funcionar, porque faltan cosas
     * se que me estoy dejando algo, relacionado con una variable $filas, pero esto es lo que me ha salido
     * @param array $datos
     * @return void
     */
    public function notificarIncidencia(array $datos): void
    {
        $sql = "INSERT INTO incidencia ('idIncidencia', 'idEstacion', 'codigo', 'descripcion', 'fecha', 'gravedad', 'estado')
                VALUES (:idIncidencia, :idEstacion, :codigo, :descripcion, :fecha, : gravedad, :estado); ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ":idIncidencia" => $datos['idIncidencia'],
            ":idEstacion" => $datos['idEstacion'],
            ":codigo" => $datos['codigo'],
            ":descripcion" => $datos['descripcion'],
            ":fecha" => $datos['fecha'],
            ":gravedad" => $datos['gravedad'],
            ":estado" => $datos['estado']
        ]);
    }
}