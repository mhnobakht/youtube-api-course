<?php

class Request
{
    private array $data = [];


    public function __construct()
    {
        $type = 'application/json';
        $ContentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (str_contains($ContentType, $type)) {

            $GetJson = json_decode(file_get_contents('php://input'), true);

            if (is_array($GetJson)) {
                $this->data = $GetJson;
            } else {
                $this->data = [];
            }
        } else {
            $this->data = $_POST;
            $this->data = $_FILES;
        }
    }



    public function body(): array
    {
        return $this->data;
    }

    public function all(): array
    {
        return array_merge($_GET, $this->data);
    }

    public function input(string $key, $default = NULL)
    {
        $AllData = $this->all();
        return $AllData[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        $AllData = $this->all();
        return array_key_exists($key, $AllData);
    }

    public function only(array $keys): array
    {
        $AllData = $this->all();
        return array_intersect_key($AllData, array_flip($keys));
    }

    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }
}
