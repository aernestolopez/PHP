<?php
/*
Ejercicio 2. Cuenta bancaria

Desarrolla una clase llamada CuentaBancaria para gestionar cuentas de clientes.

Cada cuenta tendrá:

Titular.
Número de cuenta.
Saldo.
Implementa los siguientes métodos:

ingresar($cantidad): aumenta el saldo de la cuenta.
retirar($cantidad): disminuye el saldo si existe dinero suficiente.
consultarSaldo(): devuelve el saldo actual.
mostrarDatos(): muestra el titular, número de cuenta y saldo.


Programa principal:

Crea dos cuentas bancarias.
Realiza varios ingresos y retiradas.
Intenta retirar una cantidad superior al saldo disponible.
Muestra el saldo final de ambas cuentas.

*/

class CuentaBancaria{
        public function __construct(
        private string $titular,
        private string $numeroCuenta,
        private int $saldo,
    ) {
    }


    public function ingresar(int $saldo)
    	{
            $this->saldo+=$saldo;
        }        



        public function retirar(int $retirar)
    	{
            if($this->saldo>$retirar){
             $this->saldo-=$retirar;
            }
        }
        
        
        public function consultarSaldo() : int
    	{
            return $this->saldo;
        }

        public function mostrarDatos() : string
        {
            return "Titular {$this->titular}, Numero de cuenta: {$this->numeroCuenta}, Saldo: {$this->saldo}";
        }
        }

        $cuenta1 = new CuentaBancaria("Test", "A954854654", 2000);
        $cuenta2 = new CuentaBancaria("Test2", "B7t8765", 100);


        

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
	    <h1>Cuenta Bancaria</h1>

<?php $cuenta1-> ingresar(100);
 $cuenta1-> ingresar(5500); 
 $cuenta1-> ingresar(400);
 $cuenta1-> retirar(30000);
 $cuenta1-> retirar(100)?>

<?php $cuenta2-> ingresar(1000);
 $cuenta2-> ingresar(200);
 $cuenta2-> ingresar(3);
 $cuenta2-> retirar(200);
 $cuenta2-> retirar(500)?>
<p><?php echo $cuenta1-> mostrarDatos()?></p>
<p><?php echo $cuenta2-> mostrarDatos()?></p>

</body>
</html>