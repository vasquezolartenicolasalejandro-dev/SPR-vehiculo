<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Controller\VehiculoController;
use App\View\VistaVehiculo;

$vista = new VistaVehiculo();
$controlador = new VehiculoController($vista);
$controlador->demostrar();