# Liga de Básquetbol

Aplicación web educativa para gestionar una liga de básquetbol. Permite registrar usuarios, administrar equipos y jugadores, guardar los resultados de los partidos y consultar la tabla de posiciones. Al editar o eliminar un resultado, las estadísticas se actualizan.

El proyecto usa PHP con una arquitectura de modelo, vista y controlador (MVC). La aplicación se conecta a MySQL o MariaDB mediante PDO.

## Integrantes

| Integrante | Funcionalidad |
| --- | --- |
| Christofher Hurtado Castillo (Integrante A) | Buscar equipos por nombre o ciudad y limpiar la búsqueda para recuperar el listado completo. |
| Maria Esther Zapata Salas (Integrante B) | Filtrar jugadores por equipo, conservar la selección y avisar cuando el equipo no tiene jugadores. |
| Salvador Ricardo Ocampo Torres (Integrante C) | Filtrar partidos por equipo, tanto de local como de visitante, y volver a mostrar todos los encuentros. |

## Ejecución local con XAMPP

Necesitas [XAMPP](https://www.apachefriends.org/es/index.html) con Apache, PHP 8.x y MySQL o MariaDB. PHP debe tener activas las extensiones `pdo_mysql` y `mbstring`.

### 1. Preparar la carpeta

Copia la carpeta completa del proyecto dentro de `htdocs` y llámala `Basketball-2`. Conserva los archivos ocultos, incluidos [`.htaccess`](.htaccess) y [`public/.htaccess`](public/.htaccess).

| Sistema | Ubicación del proyecto |
| --- | --- |
| Windows | `C:\xampp\htdocs\Basketball-2\` |
| Linux | `/opt/lampp/htdocs/Basketball-2/` |
| macOS | `/Applications/XAMPP/htdocs/Basketball-2/` |

Inicia **Apache** y **MySQL** desde el panel de XAMPP.

### 2. Crear la base de datos

1. Abre [phpMyAdmin](http://localhost/phpmyadmin/) y selecciona **Importar** en la página principal.
2. Selecciona [`database/schema.sql`](database/schema.sql) y ejecuta la importación. El script crea la base `liga_basquet` y sus tablas.
3. Si quieres probar los filtros con datos de ejemplo, importa después [`database/seeds.sql`](database/seeds.sql). Usa una base de práctica para evitar mezclar estos registros con datos propios.

También puedes importar los archivos desde la raíz del proyecto en Bash o Git Bash si el comando `mysql` está disponible. La segunda línea es opcional.

```bash
mysql -u root < database/schema.sql
mysql -u root < database/seeds.sql
```

### 3. Revisar la conexión

En [`app/config/config.php`](app/config/config.php), los valores predeterminados son `localhost`, base `liga_basquet`, usuario `root` y contraseña vacía. Si tu instalación utiliza otras credenciales, ajusta la configuración local. Para importar por consola con contraseña, añade `-p` después del usuario.

### 4. Entrar y comprobar el funcionamiento

Abre [http://localhost/Basketball-2/](http://localhost/Basketball-2/). Si usaste otro nombre de carpeta o puerto de Apache, adapta la dirección.

- **Sin datos de ejemplo**, selecciona **Registrarse**, crea una cuenta e inicia sesión. Crea primero los equipos para poder asignarles jugadores y registrar partidos.
- **Con datos de ejemplo**, ingresa con `demo@liga.com` y la contraseña `password`. Esta cuenta está destinada únicamente a pruebas locales.

Para comprobar los tres filtros con los datos de ejemplo, busca **San Francisco** en Equipos. Debe aparecer Golden State Warriors. Después selecciona **Los Lakers** en Jugadores y en Partidos. En una instalación nueva verás tres jugadores y dos partidos, uno como local y otro como visitante.

## Pruebas automatizadas

Desde la raíz del proyecto, ejecuta los comandos con PHP 8.x. En Linux con XAMPP puedes sustituir `php` por `/opt/lampp/bin/php`.

```bash
php tests/filtroJugadores.php
php tests/FiltroPartidosPorEquipoTest.php
```

La prueba de jugadores usa SQLite en memoria y requiere `pdo_sqlite`. La prueba de partidos consulta la base configurada y requiere MySQL o MariaDB activo. Incluye partidos de ejemplo para comprobar el filtro por equipo.

## Solución de problemas

- **No cargan los estilos.** Comprueba que Apache tenga habilitado `mod_rewrite` y permita las reglas de `.htaccess`. También puedes abrir [la entrada de public](http://localhost/Basketball-2/public/).
- **Error de conexión.** Verifica que MySQL esté activo, que exista `liga_basquet` y que las credenciales coincidan con tu instalación.
- **Configuración de Apache.** Si usas un VirtualHost, apunta su `DocumentRoot` a la carpeta `public/`. Evita exponer al navegador los archivos de configuración, los scripts SQL y el historial de Git.
