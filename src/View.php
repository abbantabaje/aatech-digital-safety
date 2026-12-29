<?php
/**
 * Tiny template renderer (no external dependency).
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

namespace AATech;

final class View
{
    /**
     * Render a template inside the shared layout.
     *
     * @param array<string,mixed> $data
     */
    public static function render(string $template, array $data = []): void
    {
        $file = AATECH_ROOT . '/templates/' . $template . '.php';
        if (!is_file($file)) {
            http_response_code(500);
            echo 'Template not found: ' . Security::e($template);

            return;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;
        $content = (string) ob_get_clean();

        $layout = (string) ($data['layout'] ?? 'layout');
        $layoutFile = AATECH_ROOT . '/templates/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            $layoutFile = AATECH_ROOT . '/templates/layout.php';
        }
        require $layoutFile;
    }

    /** Render a template without the layout (e.g. fragments). */
    public static function fragment(string $template, array $data = []): string
    {
        $file = AATECH_ROOT . '/templates/' . $template . '.php';
        if (!is_file($file)) {
            return '';
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $file;

        return (string) ob_get_clean();
    }
}
