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

require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/core/helpers.php';
require __DIR__ . '/../app/core/Controller.php';
require __DIR__ . '/../app/controllers/JugadoresController.php';

// Renderizar la vista sin el layout, que solo la incluye una vez por proceso.
class ListadoDePrueba extends JugadoresController {
    protected function view(string $vista, array $datos = []): void {
        extract($datos, EXTR_SKIP);
        require __DIR__ . '/../app/views/' . $vista . '.php';
    }
}

function listar(array $parametros): string {
    $_SESSION = ['usuario_id' => 1, 'csrf_token' => 'prueba'];
    $_GET = $parametros;
    ob_start();
    (new ListadoDePrueba())->index();
    return ob_get_clean();
}

$html = listar(['equipo_id' => '1']);
comprobar(str_contains($html, 'value="1" selected') && str_contains($html, 'Sur &amp; Sol'), 'Selección y nombre escapado');
comprobar(str_contains($html, '<td>Ana</td>') && !str_contains($html, '<td>Bruno</td>'), 'Filtro en pantalla');
$html = listar(['equipo_id' => '3']);
comprobar(str_contains($html, 'Este equipo no tiene jugadores.') && !isset($_SESSION['error']), 'Aviso de equipo vacío');
$html = listar(['equipo_id' => '']);
comprobar(str_contains($html, '<option value="">Todos</option>') && substr_count($html, '<tr>') === 4, 'Volver a Todos');
comprobar(listar([]) === $html && !isset($_SESSION['error']), 'Entrada sin parámetros');

foreach (['0', '-1', '1abc', ['1'], '999', '1.5', '1 OR 1=1'] as $valor) {
    $resultado = listar(['equipo_id' => $valor]);
    comprobar(isset($_SESSION['error']) && $resultado === $html, 'Filtro inválido: ' . json_encode($valor));
}

Database::getConexion()->exec('DELETE FROM jugadores');
comprobar(str_contains(listar([]), 'No hay jugadores registrados aún.'), 'Liga sin jugadores');
