<?php

namespace Underground\App\Repositorios;

class EstacionRepository
{
    private \PDO $pdo;

    public function listar(): array
    {
        $estaciones = [];
        $stmt = $this->pdo->query("SELECT * FROM estacion");
        $estaciones = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $estaciones;
    }
}