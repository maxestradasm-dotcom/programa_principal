<?php
require_once "Trabajador.php";

//
$persona1 = new Empleado("Maximo", "Operador", 23, 27000);
$persona2 = new Empleado("Graciela", "Diseñadora", 46, 32000);

//
echo $persona1->mostrarInfo() ."<br>";
$persona1->aumentarSalario(10);
echo "Despues del aumento: " . $persona1->mostrarInfo() ."<br>";

echo $persona2->mostrarInfo() ."<br>";
$persona2->cambiarPuesto("Supervisora");
echo "Nuevo Puesto: " . $persona2->mostrarInfo() ."<br>";
?>