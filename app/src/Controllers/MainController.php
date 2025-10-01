<?php

namespace App\Controllers;

use App\DTO\FormData;
use App\Services\PasswordMakerService;
use App\Services\PasswordVerifyService;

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


    public function submitForm()
    {
        $formData = FormData::fromArray($_POST);

        $passService = new PasswordMakerService();

        $password = $passService->make($formData);

        $passwordChecker = new PasswordVerifyService();

        $entropy = $passwordChecker->checkEntropy($password);

        $settings = [
            'length' => $formData->length,
            'big_letters' => $formData->bigLetters ? 1 : 0,
            'numbers' => $formData->numbers ? 1 : 0,
            'special_characters' => $formData->specialCharacters ? 1 : 0,
        ];
        setcookie('password_settings', json_encode($settings), time() + 86400, '/');


        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['password' => $password, 'entropy' => $entropy]);
        exit;

    }

}