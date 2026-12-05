<?php

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/helpers.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/models/Partido.php';

function assertTrue(bool $condicion, string $mensaje): void {
    if (!$condicion) {
        fwrite(STDERR, "FALLO: {$mensaje}\n");
        exit(1);
    }
}

$partidoModel = new Partido();

// 1. Validación de entrada GET con helper enteroPositivo()
assertTrue(enteroPositivo('1') === 1, 'Debe aceptar un ID de equipo entero positivo');
assertTrue(enteroPositivo('0') === null, 'Debe rechazar 0 como ID de equipo');
assertTrue(enteroPositivo('-2') === null, 'Debe rechazar IDs negativos');
assertTrue(enteroPositivo('1abc') === null, 'Debe rechazar IDs con texto');
assertTrue(enteroPositivo('') === null, 'Debe devolver null si no se seleccionó equipo');

// 2. Comportamiento de filtrado en el modelo
$todos = $partidoModel->obtenerTodos();
$sinFiltro = $partidoModel->obtenerFiltrados(null);
assertTrue(count($todos) === count($sinFiltro), 'Sin filtro debe devolver todos los partidos');

if (!empty($todos)) {
    $equipoPruebaId = (int)$todos[0]['equipo_local_id'];
    $filtrados = $partidoModel->obtenerFiltrados($equipoPruebaId);

    assertTrue(!empty($filtrados), 'Debe encontrar partidos para un equipo que ya jugó');

    foreach ($filtrados as $p) {
        $esParticipante = ((int)$p['equipo_local_id'] === $equipoPruebaId)
                       || ((int)$p['equipo_visitante_id'] === $equipoPruebaId);
        assertTrue($esParticipante, 'Cada partido filtrado debe tener al equipo como local o visitante');
    }
}

// 3. Equipo inexistente o sin partidos
$vacio = $partidoModel->obtenerFiltrados(999999);
assertTrue($vacio === [], 'Un equipo inexistente debe devolver un array vacío');

echo "OK: Todas las pruebas de Filtro de Partidos por Equipo pasaron correctamente.\n";
