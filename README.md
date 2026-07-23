# Sistema de Información Escolar

Aplicación web tipo **CRUD** para la gestión escolar, desarrollada en **PHP + MySQL/MariaDB**
con **Bootstrap 5**. Permite administrar la división territorial (domicilio), las personas
(representantes, estudiantes y profesores) y las inscripciones por periodo y año escolar.

## Módulos

| Módulo | Contenido |
|--------|-----------|
| **Domicilio** | País → Estado → Municipio → Parroquia → Ciudad (jerarquía con selects en cascada) |
| **Personas** | Personas, Padres/Representantes, Estudiantes, Profesores |
| **Inscripción** | Inscripciones, Periodos escolares, Años/grados escolares |

## Requisitos

- **PHP 8.0+** (probado en PHP 8.4) con las extensiones `mysqli` y `mbstring`.
- **MySQL 8** o **MariaDB 10.4+**.
- Un servidor web (Apache/Nginx) o el servidor embebido de PHP. **XAMPP** funciona directamente.

## Instalación

### 1. Obtener el código

Coloca el proyecto en la carpeta que sirve tu servidor web (por ejemplo `htdocs/` en XAMPP).
La aplicación **ya no depende del nombre de la carpeta** (antes requería llamarse `prueba`);
funciona con cualquier nombre gracias a `config/config.php`, que calcula la URL base
dinámicamente.

### 2. Crear la base de datos

Importa el volcado que corresponda a tu motor:

- **MySQL 8:** usa `division_territorial.sql`.
- **MariaDB:** usa `division_territorial_mariadb.sql` (idéntico, pero con la colación
  `utf8mb4_general_ci` en lugar de `utf8mb4_0900_ai_ci`, que MariaDB no soporta).

Con phpMyAdmin: crea la base `division_territorial` e importa el archivo.
Por línea de comandos:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS division_territorial CHARACTER SET utf8mb4;"
mysql -u root division_territorial < division_territorial_mariadb.sql   # o division_territorial.sql
```

### 3. Configurar la conexión

Las credenciales viven en `config/config.php` y por defecto apuntan a un entorno local
tipo XAMPP (`localhost`, usuario `root`, sin contraseña, base `division_territorial`).
Puedes sobreescribirlas **sin editar el código** mediante variables de entorno:

| Variable | Por defecto |
|----------|-------------|
| `DB_HOST` | `localhost` |
| `DB_USER` | `root` |
| `DB_PASS` | *(vacío)* |
| `DB_NAME` | `division_territorial` |
| `DB_PORT` | `3306` |
| `APP_DEBUG` | `true` (pon `false` en producción para ocultar errores) |

### 4. Ejecutar

- **Con XAMPP/Apache:** abre `http://localhost/<carpeta>/index.php`.
- **Con el servidor embebido de PHP** (desde la carpeta *padre* del proyecto):

  ```bash
  php -S localhost:8000
  # luego visita http://localhost:8000/<carpeta>/index.php
  ```

## Estructura del proyecto

```
config/config.php        Configuración central: BASE_URL dinámica, conexión (singleton),
                         helpers e() (escape), url() y redirect().
conexion/conexion.php    Compatibilidad: expone $conexion usando config.
includes/
  header.php             Layout compartido: <head>, sidebar y barra superior.
  footer.php             Cierre del layout + scripts (búsqueda en vivo, confirmaciones).
  persona_helpers.php    Validaciones reutilizables de personas (consultas preparadas).
diseño/style.css         Estilos (tema moderno, responsive, modo claro).
imagenes/                Recursos estáticos.
Lista_*.php              Listados de cada módulo (raíz).
<modulo>/                Alta (Ingresar/registro), edición (Modificar/Controlador),
                         borrado (Eliminar) y endpoints AJAX de cada módulo.
```

## Seguridad

Esta versión corrige problemas importantes respecto al código original:

- **Inyección SQL:** todas las consultas que reciben datos del usuario usan **consultas
  preparadas** (`prepare`/`bind_param`).
- **XSS:** toda la salida dinámica se escapa con `htmlspecialchars` mediante el helper `e()`.
- **Errores de base de datos** gestionados como excepciones; en producción (`APP_DEBUG=false`)
  no se muestran detalles al usuario.

## Notas

- Los IDs se generan con `AUTO_INCREMENT`; los formularios ya no dependen de calcular el
  “siguiente ID” manualmente.
- El menú lateral es colapsable y el diseño es responsive.
