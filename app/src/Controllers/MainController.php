<?php

namespace App\Controllers;

class MainController
{
    public function index()
    {
        $viewFile = __DIR__ . '/../../views/home.php';

        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo "View not found";
        }
    }

}