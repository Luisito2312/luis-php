<?php

namespace Meteorologica\Repositorios;

use Meteorologica\Config\Database;
use Meteorologica\Factorias\MedicionFactory;
use Meteorologica\Modelos\Medicion;
use Meteorologica\Modelos\TipoMedicion;

class MedicionRepository 
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::conexion();
    }

    /**
     * Recuperar todas las mediciones de la base de datos
     * @return Medicion[]
     */
    public function obtenerTodas(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM medicion ORDER BY fecha DESC, hora DESC");
        $filas = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $mediciones = [];
        foreach ($filas as $fila) {
            $mediciones[] = MedicionFactory::crear($fila);
        }

        return $mediciones;
    }

    public function buscarPorIdentificador(int $id) : ?Medicion
    {
        $stmt = $this->pdo->prepare("SELECT * FROM medicion WHERE identificador = :identificador;");
        $stmt->execute([
            ":identificador" => $id
        ]);

        $fila = $stmt->fetch(\PDO::FETCH_ASSOC);

        if(!$fila):
            return null;
        endif;

        return MedicionFactory::crear($fila);
        
    }

    public function buscarPorTipo(TipoMedicion $tipo): ?array
    {
        $stmt = $this->pdo->query("SELECT * FROM medicion WHERE tipo = :tipo;");
        $stmt->execute([
            ":tipo" => $tipo
        ]);

        $fila = $stmt->fetch(\PDO::FETCH_ASSOC);

        if(!$fila):
            return null;
        endif;

        return $fila;

    }

}