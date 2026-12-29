<?php

function PasswordHash(mixed $data)
{
    return password_hash($data, PASSWORD_DEFAULT);
}

function PasswordVerify(mixed $data, string $HashPassword)
{
    return password_verify($data, $HashPassword);
}



?>
