<?php
session_start();


function normalizarTexto($texto) {
    $originales = ['Á', 'É', 'Í', 'Ó', 'Ú', 'á', 'é', 'í', 'ó', 'ú'];
    $reemplazos = ['A', 'E', 'I', 'O', 'U', 'a', 'e', 'i', 'o', 'u'];
    return strtolower(trim(str_replace($originales, $reemplazos, $texto)));
}
// =========================================================================
// TAREA 1: SESIONES, REINICIO, VACIADO Y REDIRECCIÓN HEADER (2 puntos)
// =========================================================================
// TODO:
$equipos = [
    "Real Betis", 
    "Sevilla FC", 
    "Real Madrid", 
    "FC Barcelona", 
    "Atlético de Madrid", 
    "Athletic Club"
];

$partidosIniciales = [
    ['local' => 'Real Betis', 'visitante' => 'Sevilla FC', 'goles_local' => 2, 'goles_visitante' => 1],
    ['local' => 'Real Madrid', 'visitante' => 'FC Barcelona', 'goles_local' => 1, 'goles_visitante' => 3],
    ['local' => 'Atlético de Madrid', 'visitante' => 'Athletic Club', 'goles_local' => 2, 'goles_visitante' => 2]
];



// TODO 1.1: 

//Vaciar partidos mediante GET
if(isset($_GET["vaciar"])){
    $_SESSION['partidos'] = [];
    $mensaje = "Partidos eliminados";
    header("Location:plantilla_examen_alumnos.php?mensaje=" . urlencode($mensaje));
    exit;
}


// TODO 1.2: 
//Reinicio mediate GET
if(isset($_GET["reset"])){
    session_destroy();
    $mensaje="Partidos inciales restaurados";
    header("Location:plantilla_examen_alumnos.php?mensaje=" . urlencode($mensaje));
    exit;
}

// TODO EXTRA 5.2 (+0,5 pts): 

if (isset($_POST['eliminar'])) {
    $indice = (int) ($_POST['eliminar']);
    if (isset($_SESSION['partidos'][$indice])) {
        unset($_SESSION['partidos'][$indice]);
        $_SESSION['partidos'] = array_values($_SESSION['partidos']);
    }
    $mensaje= "Partido Borrado";
    header("Location:plantilla_examen_alumnos.php?mensaje=". urlencode($mensaje));
    exit;
}
// TODO 1.3: Si no existe $_SESSION['partidos'], inicialízala con $partidosIniciales.
//Inicialización si no existe la sesion de partidos
if (!isset($_SESSION['partidos'])) {
    $_SESSION['partidos'] = $partidosIniciales;
}

// =========================================================================
// TAREA 2: PROCESAR FORMULARIO POST CON TRY / CATCH Y SESIONES (2,5 puntos)
// =========================================================================
$mensajeError = "";
$mensajeExito = "";

// TODO: Comprueba si la petición es POST.
// Dentro de un bloque try / catch:
// 1. Recoge los datos del formulario (local, visitante, goles_local, goles_visitante).
// 2. Valida (lanzando Exception con mensaje descriptivo si falla):
//    - Que ambos equipos existan en el array $equipos.
//    - Que el equipo local y el visitante no sean el mismo.
//    - Que los goles sean numéricos y mayores o iguales a 0.
//    - [EXTRA 5.1 (+0,5 pts)]: Que no exista ya ese mismo partido (mismo local y mismo visitante) en $_SESSION['partidos'].
// 3. Si todo es correcto, añade el partido al array $_SESSION['partidos'] (convirtiendo goles a int) y guarda un mensaje en $mensajeExito.
// 4. En el catch, guarda el mensaje de la excepción en $mensajeError.
function validarDatos(string $local, string $visitante, string $golesLocal, string $golesVisitante, array $partidos, array $equipos){
     //Que ambos equipos existan en el array $equipos.
if (array_search($local, $equipos) === false || array_search($visitante, $equipos) === false) {
        throw new Exception("Alguno de los equipos no existe en la liga.");
    }
//    - Que el equipo local y el visitante no sean el mismo.
    if($local === $visitante){
        throw new Exception("El equipo local y el visitante no pueden ser el mismo");
    }
//    - Que los goles sean numéricos y mayores o iguales a 0.
    if(!ctype_digit($golesLocal) || !ctype_digit($golesVisitante)){
        throw new Exception("Los goles deben ser dígitos y mayores o igual a 0");
    }

    //- [EXTRA 5.1 (+0,5 pts)]: Que no exista ya ese mismo partido (mismo local y mismo visitante) en $_SESSION['partidos'].
    foreach ($partidos as $partido){
    if($partido["local"] === $local && $partido["visitante"] === $visitante){
        throw new Exception("No se puede jugar el mismo partido");
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST["agregar"])){
    $local = htmlspecialchars(trim($_POST["local"] ?? ''));
    $visitante = htmlspecialchars(trim($_POST["visitante"] ?? ''));
    $golesLocal = htmlspecialchars(trim($_POST["goles_local"] ?? ''));
    $golesVisitante = htmlspecialchars(trim($_POST["goles_visitante"] ?? ''));
    
    try{
        validarDatos($local, $visitante, $golesLocal, $golesVisitante, $_SESSION['partidos'], $equipos);
        
        $_SESSION['partidos'] [] = [
            'local' => $local, 
            'visitante' => $visitante, 
            'goles_local' => (int)$golesLocal, 
            'goles_visitante' => (int)$golesVisitante
        ];
        $mensaje= "Partido añadido";
        header("Location:plantilla_examen_alumnos.php?mensaje=". urlencode($mensaje));
        exit;
    }catch(Throwable $e){
        $mensajeError = $e -> getMessage();
        }
    }
}



// =========================================================================
// TAREA 3: FUNCIÓN PARA CALCULAR PUNTOS, GOLES Y ORDENAR CON USORT (3,5 puntos)
// =========================================================================
function obtenerClasificacion($equipos, $partidos) {
    $tabla = [];

    // TODO 3.1: Inicializa cada equipo en $tabla con 'equipo', 'puntos' => 0 y 'gf' => 0.
    foreach ($equipos as $equipo) {
        $tabla[$equipo] = ['equipo' => $equipo, 'puntos' => 0, 'gf' => 0];
    }

    
    // TODO 3.2: Recorre $partidos y suma los goles a favor ('gf') y los puntos:
    // - Victoria: +3 puntos al ganador.
    // - Empate: +1 punto a cada equipo.
    foreach ($partidos as $partido) {
        $tabla[$partido['local']]['gf'] += $partido['goles_local'];
        $tabla[$partido['visitante']]['gf'] += $partido['goles_visitante'];

        if ($partido['goles_local'] > $partido['goles_visitante']) {
            $tabla[$partido['local']]['puntos'] += 3;
        } elseif ($partido['goles_local'] < $partido['goles_visitante']) {
            $tabla[$partido['visitante']]['puntos'] += 3;
        } else {
            $tabla[$partido['local']]['puntos'] += 1;
            $tabla[$partido['visitante']]['puntos'] += 1;
        }

}


    // TODO 3.3: Ordena $tabla de mayor a menor por 'puntos'.
    // En caso de empate a puntos, desempata de mayor a menor por goles a favor ('gf').
    $tabla = array_values($tabla);
        usort($tabla, function ($a, $b) {
        if ($a['puntos'] !== $b['puntos']) {
            return $b['puntos'] <=> $a['puntos'];
        }
        return $b['gf'] <=> $a['gf'];
    });
    return $tabla;
}


function maxGoleador($tabla){
    usort($tabla, function ($a, $b) {
          return $b['gf'] <=> $a['gf'];
    });
    return reset($tabla);
}


$mensajeExito = $_GET['mensaje'] ?? '';

$clasificacion = obtenerClasificacion($equipos, $_SESSION['partidos']);
$equipoGoleador= maxGoleador($clasificacion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Examen PHP - Clasificación LALIGA</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        .bloque { background: white; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ccc; }
        table { width: 60%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background: #333; color: white; }
        .error { color: #d32f2f; font-weight: bold; }
        .exito { color: #2e7d32; font-weight: bold; }
        .acciones { margin-bottom: 15px; }
        .acciones button { padding: 6px 12px; margin-right: 10px; cursor: pointer; font-weight: bold; }
        .form-eliminar { display: inline; margin-left: 10px; }
        .btn-eliminar { background: #d32f2f; color: white; border: none; padding: 2px 8px; border-radius: 3px; cursor: pointer; font-size: 0.85em; }
        .btn-eliminar:hover { background: #b71c1c; }
    </style>
</head>
<body>

    <h1>Gestor de Clasificación - LALIGA</h1>
    
    <!-- BOTONES DE CONTROL DE SESIÓN (GET) -->
    <form method="GET" action="" class="acciones">
        <button type="submit" name="reset" value="1">Reiniciar partidos iniciales</button>
        <button type="submit" name="vaciar" value="1">Vaciar tabla (0 partidos)</button>
    </form>

    <!-- BLOQUE 1: FORMULARIO AÑADIR PARTIDO (POST) -->
    <div class="bloque">
        <h3>1. Añadir resultado de partido</h3>
        
        <?php if ($mensajeError !== ""): ?>
            <p class="error"><?= htmlspecialchars($mensajeError) ?></p>
        <?php endif; ?>

        <?php if ($mensajeExito !== ""): ?>
            <p class="exito"><?= htmlspecialchars($mensajeExito) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            Local: 
            <select name="local">
                <?php foreach ($equipos as $eq): ?>
                    <option value="<?= htmlspecialchars($eq) ?>"><?= htmlspecialchars($eq) ?></option>
                <?php endforeach; ?>
            </select>
            
            Goles: <input type="number" name="goles_local" value="0" style="width: 50px;" required>
            <strong> - </strong>
            Goles: <input type="number" name="goles_visitante" value="0" style="width: 50px;" required>
            
            Visitante: 
            <select name="visitante">
                <?php foreach ($equipos as $eq): ?>
                    <option value="<?= htmlspecialchars($eq) ?>" <?= ($eq === 'Sevilla FC') ? 'selected' : '' ?>><?= htmlspecialchars($eq) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" name="agregar">Guardar Partido</button>
        </form>
    </div>

    <!-- BLOQUE 2: BUSCADOR POR NOMBRE (GET + CADENAS) -->
    <div class="bloque">
        <h3>2. Buscar posición de un equipo</h3>
        <form method="GET" action="">
            <input type="text" name="buscar" placeholder="Escribe un equipo..." value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
            <button type="submit" name="buscador">Buscar</button>
            <button type="button" onclick="window.location.href=window.location.pathname">Limpiar</button>
        </form>

        <?php
        // =========================================================================
        // TAREA 4: BUSCADOR CON CADENAS Y GET (2 puntos)
        // =========================================================================
        // TODO:
        // 1. Busca en $clasificacion los equipos cuyo nombre contenga el texto buscado (sin distinguir mayúsculas/minúsculas).
        // 2. Muestra por pantalla su posición (índice + 1), nombre, puntos y goles a favor.
        // 3. Si no hay ninguna coincidencia, muestra un mensaje de error.
        if(isset($_GET["buscar"]) && $_GET["buscar"] !=''){
        $nombreBuscar = normalizarTexto($_GET['buscar']);
        $encontrado = false;
         foreach ($clasificacion as $pos => $datos) {
        if (str_contains(normalizarTexto($datos['equipo']), $nombreBuscar)) {
            echo "<p> ".$datos['equipo'] . " ocupa la posición número <strong> ". $pos + 1 . "</strong> en la clasificación. Tiene " . $datos['puntos'] . 
            " puntos y tiene " . $datos["gf"] . " goles a favor</p>";
            $encontrado = true;
        }
    }
    if(!$encontrado){
        echo "<p class='error'>No se ha encontrado al equipo</p>";
    }
        }
        ?>
    </div>

    <!-- BLOQUE 3: TABLA DE CLASIFICACIÓN -->
    <div class="bloque">
        <h3>3. Clasificación Actual</h3>
        <table>
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Equipo</th>
                    <th>Puntos</th>
                    <th>Goles a Favor (GF)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clasificacion as $indice => $fila): ?>
                    <tr>
                        <td><strong><?= $indice + 1 ?>º</strong></td>
                        <td><?= htmlspecialchars($fila['equipo']) ?></td>
                        <td><strong><?= $fila['puntos'] ?></strong></td>
                        <td><?= $fila['gf'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- TODO EXTRA 5.3 (+0,5 pts): Recorre $clasificacion y muestra aquí en un párrafo el equipo máximo goleador y sus goles (o indica si aún no hay goles) -->
        <p>Equipo más goleador</p>
        <?php if($equipoGoleador["gf"] !=0):?> 
        <p><?php echo $equipoGoleador["equipo"] ?> <?php echo $equipoGoleador["gf"] ?> Goles</p>
        <?php else:?>
            <p>No hay aún un equipo goleador</p>
        <?php endif;?>
    </div>

    <!-- BLOQUE 4: HISTORIAL DE PARTIDOS EN SESIÓN -->
    <div class="bloque">
        <h3>4. Partidos registrados en sesión (Total: <?= count($_SESSION['partidos']) ?>)</h3>
        <?php if (empty($_SESSION['partidos'])): ?>
            <p>No hay partidos registrados todavía. Añade uno arriba o reinicia los datos.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($_SESSION['partidos'] as $indice => $p): ?>
                    <li style="margin-bottom: 6px;">
                        <?= htmlspecialchars($p['local']) ?> 

                        <?= htmlspecialchars($p['visitante']) ?>
                        <!-- TODO EXTRA 5.2: Añade aquí un formulario GET en línea con un botón que envíe name-->
                            <strong><?= $p['goles_local'] ?> - <?= $p['goles_visitante'] ?></strong> 
                            <form method="POST" action="">
                            <button type="submit" name="eliminar" value="<?php echo $indice; ?>">Eliminar  </button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

</body>
</html>
