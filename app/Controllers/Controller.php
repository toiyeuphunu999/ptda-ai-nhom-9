<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected View $view;
    private ?Database $databaseConnection = null;

    public function __construct(View $view, ?Database $database = null)
    {
        $this->view = $view;
        $this->databaseConnection = $database;
    }

    protected function database(): Database
    {
        if ($this->databaseConnection instanceof Database) {
            return $this->databaseConnection;
        }

        $configFile = dirname(__DIR__, 2) . "/config/database.php";
        $config = require $configFile;

        $this->databaseConnection = new Database($config);

        return $this->databaseConnection;
    }
}
