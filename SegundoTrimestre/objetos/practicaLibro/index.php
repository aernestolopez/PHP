<?php

/* Creación de una clase llamada libro 
 
 Método anterior a PHP 8

class Libro {
    // 1. Primero se declaran las propiedades arriba
    private string $titulo;
    private string $autor;
    private int $publicacion;
    private int $paginas;

    // 2. El constructor recibe parámetros normales (sin 'private')
    public function __construct(
        string $titulo,
        string $autor,
        int $publicacion,
        int $paginas
    ) {
        // 3. Se asignan manualmente una por una
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->publicacion = $publicacion;
        $this->paginas = $paginas;
    }
}

*/

class Libro
{
	
//Método constructor PHP 8

	function __construct(private string $titulo,private string $autor,private int $publicacion,private int $paginas)
	{	
        // Aquí podriamos añadir código para por ejemplo:
        //Validar datos: Por ejemplo que $paginas sea > 0
        //Guardar título en mayúsculas 

        /*if ($this->paginas <= 0) {
            throw new InvalidArgumentException("El libro debe tener al menos 1 página.");
        }
        $this->titulo = trim($titulo);*/
    }

//Cuidado con los espacios en blanco después de $this. Si los ponemos entre llaves, si permite espacios. Las llaves sólo funcionan dentro de las comillas dobles
    	public function mostrarInformacion() : string
    	{
          return " Título: $this->titulo. Autor: $this->autor: Año de publicación: $this->publicacion : Total de páginas: $this->paginas"; 
                    // Ojo con poner $this->$titulo


         /* return "Título: {$this -> titulo}:<br> " . 
           "Autor: {$this->autor}. " . 
           "Año de publicación: {$this->publicacion}. " . 
           "Total de páginas: {$this->paginas}"; */
 
        }

public function esAntiguo() : bool
    	{
    		if ( $this->publicacion < 2000) 
          return  true;
          return false;
        }        
}


$libro1 = new Libro("Amanecer", "Antonio", 1985, 255);
$libro2 = new Libro("Estamos en diciembre","Marcos", 2025, 215);
$libro3 = new Libro("Mañana no vengo","Joaquin", 2000, 150);

 ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Libros</title>
</head>
<body>
	<!-- Mostramos los datos de cada libro -->
	    <h1>Catálogo de Libros</h1>

<p><?php echo $libro1 -> mostrarInformacion()?></p>
<p><?php echo $libro2 -> mostrarInformacion()?></p>
<p><?php echo $libro3-> mostrarInformacion()?></p>

<?php
if ($libro1->esAntiguo() || ($libro2->esAntiguo() || $libro3->esAntiguo()))
echo "Hay algún libro antigüo";

else
echo "No tienes libros antigüos";
?>

</body>
</html>