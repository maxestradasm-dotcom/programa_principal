<?php
//Representa al trabajdor de la empresa
class Empleado {
    //ATRIBUTOS
    private $nombre;
    private $puesto;
    private $edad;
    private $salario;

    //CONSTRUCTOR
    public function __construct($nombre, $puesto, $edad, $salario)
    {
        $this->nombre = $nombre;
        $this->puesto = $puesto;
        $this->edad = $edad;
        $this->salario = $salario;
    }

    //M E T O D O S
    public function mostrarInfo() {
        return "Nombre: $this->nombre, Puesto: $this->puesto, Edad: $this->edad, Salario: $this->salario";
    }

    public function aumentarSalario($porcentaje){
        $this->salario += $this->salario * ($porcentaje / 100);
    }

    public function cambiarPuesto($nuevoPuesto){
        $this->puesto = $nuevoPuesto;
    }
}
?>