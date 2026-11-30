<?php

declare(strict_types=1);

use Twig\Environment;

final class RobotController
{
    private RobotRepository $repositorio;
    private Environment $twig;

    public function __construct(Environment $twig)
    {
        $this->repositorio = new RobotRepository();
        $this->twig = $twig;
    }

    public function listar(): void
    {
        $robots = $this->repositorio->obtenerTodos();

        echo $this->twig->render('robots.html.twig', [
            'titulo' => 'Panel de control - Inventario de robots',
            'robots' => $robots
        ]);
    }
}