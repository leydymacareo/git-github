<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {


    echo "*******VARIABLES Y TIPOS DE VARIABLES********** <br><br>" ;

    $name = "Leydy Macareo"; // Variable tipo string

    echo $name;

    $age = rand(18, 40); // Variable tipo entero
    $height = 1.63; // Variable tipo decimal

    $isloging = true; // Variable boolean 

    echo "<br><br>";
    echo "Mi nombre es $name, tengo $age años y mido $height metros";



});
