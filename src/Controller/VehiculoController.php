<?php

namespace Controller;
use View\VistaVehiculo;
use Model\Vehiculo;
use Model\Auto;
use Model\Moto;

class VehiculoController {
    private $vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista){
        $this -> vista = $vista;
    }

    //DEMOSTRACIÓN 
    public function demostrar(){
        $this -> vista -> mostrarTitulo("Demostración de POO - Vehiculos MVC ADSO 3314171");
        $vehiculos = array(
            new Vehiculo("Genérica", "Vehículo", "Disponible"), 
            new Auto("For", "Nuevesitico", 2), 
            new Auto("Volkswagen", "Usado", 5), 
            new Moto("Yamaha", "Nuevo", 150), 
            new Moto("Suzuki", "En reparación", 250), 
        );

        $this -> vista -> mostrarSeparador();
        
        foreach($vehiculos as $vehiculo){
            $this -> vista -> mostrarVehiculo($vehiculo);
        }

        $this -> vista -> mostrarSeparador();
    }
}