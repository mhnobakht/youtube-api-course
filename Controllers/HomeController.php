<?php

namespace Controllers;

class HomeController
{


    public function index()
    {
        $data = Request()->all();
        return Response()->json([
            'status' => true,
            'data' => $data,
            'Password Hash' => PasswordHash('alex123456'),
            'Password Verifie' => PasswordVerify('alex123456', '$2y$12$XRgt6vizi9XxLYpw0dhM5.7NcZ/4LzZ60nWMjeo2HVuwIJddtc8MG')
        ]);
    }

    public function auth()
    {
        echo 'auth error';
        return false;
    }

}
