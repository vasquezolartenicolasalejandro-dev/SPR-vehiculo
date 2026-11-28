<?php

// importancia de modelos

//require_once __DIR__."/../model/Vehiculo.php";
//require_once __DIR__."/../model/Auto.php";
//require_once __DIR__."/../model/Moto.php";

namespace App\Controller;

use App\Model\Vehiculo;
use App\Model\Auto;
use App\Model\Moto;
use App\View\VistaVehiculo;

// importancio de vista

//require_once __DIR__."/../view/VistaVehiculo.php";


class VehiculoController {
    private $vista;
    /**
     * @param VistaVehiculo $vista
     */

    public function __construct(VistaVehiculo $vista) {
        $this->vista=$vista;
    }


    // Demostración

    public function demostrar(){
        $this->vista->mostrarTitulo("DEmostracion de POO - Vehiculos MVC ADSO 3314171");
        $vehiculos = array (
            new Vehiculo("Generica", "vehiculo", "disponibilidad"),
            new Auto("Ford", "Nuevesitico",2),
            new Auto("Volkswagen", "Usado",5),
            new Auto("Ymaha", "Nuevo",150),
            new Auto("Suzuki", "En reparacion",250),
    );
    $this->vista->mostrarSeparador();

    foreach ($vehiculos as $vehiculo){
        $this->vista->mostrarVehiculo($vehiculo);
    }

    $this->vista->mostrarSeparador();
    }
}