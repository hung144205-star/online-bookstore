<?php

class App
{
    public function __construct()
    {
        // Register autoloader
        spl_autoload_register([$this, 'loadClass']);
    }

    public function run()
    {
        // Load router and dispatch
        require_once 'core/Router.php';
        Router::dispatch();
    }

    private function loadClass($className)
    {
        // Normalize and support both namespaced and non-namespaced classes.
        $relativePath = str_replace('\\', '/', $className);
        $simpleClassName = basename($relativePath);

        $candidates = [
            BASE_PATH . '/core/' . $simpleClassName . '.php',
            BASE_PATH . '/app/controllers/' . $simpleClassName . '.php',
            BASE_PATH . '/app/controllers/Admin/' . $simpleClassName . '.php',
            BASE_PATH . '/app/controllers/' . $relativePath . '.php',
            BASE_PATH . '/app/models/' . $simpleClassName . '.php',
            BASE_PATH . '/app/' . $relativePath . '.php'
        ];

        foreach ($candidates as $file) {
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
}
