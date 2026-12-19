# Filtrar jugadores por equipo · Issue #2

Práctica de GitFlow de la integrante B. Las fechas del 4 al 19 de diciembre
de 2026 son simuladas para analizar el historial en grupo. La rama se creó
el 20 de diciembre y los cambios se prepararon después con ayuda de IA.

## Qué debe poder hacer el usuario

- Elegir un equipo y ver únicamente sus jugadores, con la selección visible.
- Volver al listado completo con «Todos».
- Distinguir un equipo sin jugadores de una liga sin jugadores.
- Recuperar el listado sin errores si la URL contiene un identificador inválido.

## Cómo probarlo en la aplicación

1. Inicia sesión y abre Jugadores. Comprueba el listado inicial.
2. Elige un equipo y pulsa **Filtrar**. Revisa la columna Equipo y recarga
   la página para comprobar que el selector conserva el valor.
3. Selecciona un equipo vacío. Debe aparecer «Este equipo no tiene jugadores».
4. Vuelve a **Todos** y pulsa **Filtrar** para quitar el filtro.
5. Cambia el parámetro de la URL a `equipo_id=1abc`. Debe aparecer un
   aviso y el listado completo. Repite con un ID inexistente.

## Recorrido del código

El formulario envía `controller=Jugadores&action=index&equipo_id=1` por GET.
El controlador obtiene los equipos, valida el entero y comprueba su existencia.
El modelo recibe un ID o `null`. Solo añade la condición SQL cuando hay ID
y enlaza el valor como entero con PDO. La vista compara cada opción con
el ID validado para marcar la selección. No se requieren migraciones.

## Pruebas y revisión en el Meet

Desde la raíz, con PHP 8 y PDO SQLite, ejecuta:

```bash
/opt/lampp/bin/php tests/filtroJugadores.php
```

Las 18 comprobaciones pasaron con PHP de XAMPP y SQLite en memoria.
Cubren modelo, controlador y vista sin usar la base de datos del proyecto.
La prueba del 6 falla intencionalmente hasta implementar el filtro el 7.
Para comparar ambos pasos desde la rama de la práctica:

```bash
git log --reverse --format='%ai %h %s' 6ef7316..HEAD
git show 296fc92
git show eb336da
git diff 6ef7316 HEAD -- app/models/Jugador.php
```
