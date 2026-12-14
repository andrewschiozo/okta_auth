<?php

namespace src\util;

class View
{
    private static string $viewPath = __DIR__ . DS . '..' . DS . 'resources' . DS . 'views' . DS;

    private static function header()
    {
        require_once self::$viewPath . 'header.php';
    }

    private static function footer()
    {
        require_once self::$viewPath . 'footer.php';
    }

    public static function render(string $content)
    {
        self::header();
        echo $content;
        self::footer();
    }
}