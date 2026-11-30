<?php

// 1. Clase que representa un artículo individual
class Producto
{
    public function __construct(
        private string $nombre,
        private float $precio,
        private int $stock
    ) {
        if ($precio < 0 || $stock < 0) {
            throw new InvalidArgumentException("El precio y el stock no pueden ser negativos.");
        }
    }

    // Métodos "getter" para leer propiedades privadas de forma segura
    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    // Método que modifica el estado interno del objeto
    public function descontarStock(int $cantidad): bool
    {
        if ($cantidad > $this->stock) {
            return false; // No hay suficientes unidades
        }

        $this->stock -= $cantidad;
        return true;
    }

    public function getInfo(): string
    {
        return "{$this->nombre} - {$this->precio} € (Disponibles: {$this->stock})";
    }
}

// 2. Clase que agrupa varios objetos Producto (Composición)
class Carrito
{
    /** @var array<int, array{producto: Producto, cantidad: int}> */
    private array $items = [];

    public function agregar(Producto $producto, int $cantidad = 1): void
    {
        if ($producto->descontarStock($cantidad)) {
            $this->items[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
            ];
            echo "<pre>Añadido: {$cantidad}x {$producto->getNombre()}</pre>";
        } else {
            echo "<pre>Sin stock suficiente para: {$producto->getNombre()}</pre>";
        }
    }

    public function calcularTotal(): float
    {
        $total = 0.0;

        foreach ($this->items as $item) {
            $total += $item['producto']->getPrecio() * $item['cantidad'];
        }

        return $total;
    }

    public function mostrarResumen(): void
    {
        echo "\n--- RESUMEN DEL CARRITO ---\n";
        foreach ($this->items as $item) {
            $subtotal = $item['producto']->getPrecio() * $item['cantidad'];
            echo "<pre>- {$item['cantidad']}x {$item['producto']->getNombre()}: {$subtotal} €</pre>";
        }
        echo "<pre>TOTAL A PAGAR: " . number_format($this->calcularTotal(), 2) . " €</pre>";
    }
}

// --- USO DEL CÓDIGO (Instanciación) ---

// Creamos los objetos producto
$teclado = new Producto("Teclado Mecánico", 59.99, 5);
$raton = new Producto("Ratón Inalámbrico", 25.50, 2);

// Creamos el objeto carrito
$miCarrito = new Carrito();

// Interactuamos entre objetos
$miCarrito->agregar($teclado, 1);
$miCarrito->agregar($raton, 2);
$miCarrito->agregar($raton, 1); // Fallará porque ya no queda stock

// Mostramos resultados
$miCarrito->mostrarResumen();

echo "\nEstado actual en almacén:\n";
echo $teclado->getInfo() . "\n";
echo $raton->getInfo() . "\n";