<?php

class Response
{
    public function json(array $data = [], int $status = 200)
    {
        http_response_code($status);
        echo json_encode($data, JSON_PRETTY_PRINT);
    }
}
