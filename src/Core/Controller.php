<?php

namespace App\Core;

class Controller
{
    /**
     * Renderiza una vista y devuelve el HTML generado
     */
    protected function renderView(string $view, array $data = []): string
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        return ob_get_clean();
    }

    /**
     * Renderiza un layout pasando contenido y datos
     */
    protected function renderLayout(string $layout, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../Views/' . $layout . '.php';
    }
}
