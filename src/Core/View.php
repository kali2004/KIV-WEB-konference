<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = [], string $layout = 'main'): void
    {
        $viewPath = __DIR__ . '/../Views/' . $template . '.php';
        $layoutPath = __DIR__ . '/../Views/layouts/' . $layout . '.php';

        // Z pole ['title' => 'Ahoj'] udělá v šabloně proměnnou $title
        extract($data, EXTR_SKIP);

        // Zachytí výstup podstránky do proměnné $content
        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        // Vykreslí hlavní kostru stránky, která uvnitř vypíše $content
        require $layoutPath;
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}