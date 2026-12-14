<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], string $layout = 'default'): void
    {
        $templatePath = __DIR__ . '/../views/' . $template . '.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException(sprintf('Vue introuvable : %s', $template));
        }

        $content = static function () use ($templatePath, $data): void {
            extract($data, EXTR_SKIP);
            require $templatePath;
        };

        $layoutPath = __DIR__ . '/../views/layouts/' . $layout . '.php';

        if (!is_file($layoutPath)) {
            throw new \RuntimeException(sprintf('Layout introuvable : %s', $layout));
        }

        extract($data, EXTR_SKIP);
        require $layoutPath;
    }
}
