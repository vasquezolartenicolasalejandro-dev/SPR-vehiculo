<?php
namespace App\View;

use App\Model\Vehiculo;

class VistaVehiculo {

    /**
     * @parem Vehiculo $vehiculo
     */

    public function mostrarVehiculo(vehiculo $vehiculo) {
      echo $vehiculo->mostrarInfo() . PHP_EOL;
    }

    public function mostrarSeparador(){
        echo str_repeat("-", 60) . PHP_EOL;
    }

    /** 
     * @param string $titulo
     */
    public function mostrarTitulo($titulo) {
        echo PHP_EOL ."=== {$titulo} ===" . PHP_EOL;
    }

}