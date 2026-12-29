<?php
header('Content-Type: application/json');

// include files
require_once 'autoload.php';
require_once 'Core/App.php';
require_once 'routes.php';


$route->Run();
