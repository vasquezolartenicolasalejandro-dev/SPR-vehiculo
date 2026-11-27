<?php


require_once __DIR__ ."/controller/VehiculoController.php";
require_once __DIR__ ."/view/VistaVehiculo.php";


$vista = new vistaVehiculo();
$controler = new VehiculoController($vista);

$controller->demostrar();
