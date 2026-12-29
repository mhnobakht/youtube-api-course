<?php
use Controllers\HomeController;

$route = new Router();



$route->post('/', [HomeController::class, 'index']);
