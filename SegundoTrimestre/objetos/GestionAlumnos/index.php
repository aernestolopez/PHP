<?php
class Alumno{
        public function __construct(
        private string $nombre,
        private string $apellidos,
        private string $numExpediente,
        private float $notaProg
    ) {
    }

    public function MostrarDatos()
    {
        return "Nombre {$this->nombre}, Apellidos {$this->apellidos}, 
        Número de expediente {$this->numExpediente}, Nota de programación {$this->notaProg}";
    }    


    public function aprobar(): bool
    {
        return $this->notaProg >= 5;
    }

    public function modificarNota(float $nuevaNota){
        $this->notaProg = $nuevaNota;
    }

}


$alumnos = [
    new Alumno("Laura", "García Pérez", "EXP-001", 8.5),
    new Alumno("Carlos", "Martínez López", "EXP-002", 4.2),
    new Alumno("Elena", "Ruiz Sánchez", "EXP-003", 5.0),
    new Alumno("Javier", "Gómez Torres", "EXP-004", 3.8)
];

echo "--- LISTADO DE ALUMNOS ---<br> <br>";
foreach ($alumnos as $alumno) {
    echo $alumno->mostrarDatos() . "<br> <br>";
}


echo "\n--- ALUMNOS APROBADOS ---<br> <br>";
foreach ($alumnos as $alumno) {
    if ($alumno->aprobar()) {
        echo "{$alumno->MostrarDatos()} ha aprobado. <br> <br>";
    }
}

?>