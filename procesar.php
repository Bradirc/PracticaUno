<?php
//1. activamos el tipado para php 8x

declare(strict_types=1);
//verificamos si los datos llegaron por el metodo POST
if($_SERVER["REQUEST_METHOD"] === "POST") { 
    //RECEPCION (formulario) y conversion de tipos (casteo/parseo)
    //utilizamos un operador ?? null si el dato no existe
    $componenteRecibido = ($_POST['componente'] ?? '');
    //convertimos el sitring a un numero entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    // tabjamos con el checkbox
    $esInstitucional = isset($_POST['institucional']) ? true : false;
    ESTRUCTURA DE CONTROL (condicionales)  funcion de php 8.x 'match' Equivalente a un switch pero mas potente
    $precioUnitario = match($componenteRecibido){
        'procesador' => 350.50,
        'ram' => 85.00,
        'almacenamiento' => 120.25,
        default => 0.00, //valor por defecto si no coincide con ningun caso
    };

    //operadores y expresiones
    $subtotal = $precioUnitario * $cantidad;
    //aplicamos un descuento
    $descuento = 0.0;
    //estructura de control para aplicar la logica del negocio
    if($esInstitucional){
        $descuento = $subtotal * 0.10; //10% de descuento para compras institucionales
    }
    //expresion final
    $totalPagar = $subtotal - $descuento;
}


?>