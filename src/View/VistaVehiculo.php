<?php

namespace View;
use Model\Vehiculo;

class VistaVehiculo {

/**
 * @param Vehiculo $vehiculo
 */
public function mostrarVehiculo(Vehiculo $vehiculo){

    echo $vehiculo-> mostrarInfo() . "<br>";
}

public function mostrarSeparador(){
    echo str_repeat('-', 60) . "<br>";
}

/**
 * @param string $titulo
 */
    public function mostrarTitulo($titulo){
        echo "<br>" . "=== {$titulo} ===" . "<br>";
    }
}