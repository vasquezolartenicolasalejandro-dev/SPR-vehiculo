<?php

class VistaVehiculo {

namespace App\View;
    /**
     * @parem Vehiculo $vehiculo
     */

    public function mostrarVehiculo(vehiculo $vehiculo) {
      echo $vehiculo->mostrarVehiculo(); . PHP_EOL;
    }

    public function mostarSeparador(){
        echo str_repeat("-", 60) . PHP_EOL;
    }

    /** 
     * @param string $titulo
     */
    */
    public function mostrarTitulo($titulo) {
        echo PHP_EOL ."=== {$titulo} ===" . PHP_EOL;
    }

}