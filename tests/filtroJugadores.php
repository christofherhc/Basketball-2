<?php

require __DIR__ . '/datosJugadores.php';
require __DIR__ . '/../app/core/Model.php';
require __DIR__ . '/../app/models/Jugador.php';

function comprobar(bool $condicion, string $caso): void {
    if (!$condicion) {
        throw new RuntimeException($caso);
    }
    echo "OK - $caso\n";
}

$modelo = new Jugador();
$sur = $modelo->obtenerTodos(1);
comprobar(array_column($sur, 'nombre') === ['Ana', 'Zoe'], 'Solo el equipo elegido, en orden');
comprobar($sur[0]['nombre_equipo'] === 'Sur & Sol', 'Nombre del equipo');
comprobar($modelo->obtenerTodos(3) === [], 'Equipo sin jugadores');

$todos = $modelo->obtenerTodos();
comprobar(array_column($todos, 'nombre') === ['Ana', 'Bruno', 'Zoe'], 'Listado completo');
comprobar($modelo->obtenerTodos(null) === $todos, 'Todos equivale a omitir el filtro');
