# Proyecto de Registro PHP + MySQL

Aplicación solicitada para el parcial: formulario de inscripción con validaciones en PHP, almacenamiento en MySQL y reporte de datos.

## Requisitos

- WAMP/XAMPP con PHP 8+.
- MySQL 5.7+.
- Navegador moderno.

## Estructura

- `public/index.php`: formulario con los campos requeridos y estilos CSS.
- `public/save_registration.php`: validaciones del lado del servidor e inserción.
- `public/report.php`: reporte/tablas con los datos guardados.
- `config/Database.php`: clase de conexión PDO reutilizable.
- `db/schema.sql`: script para crear base de datos/tablas/vista.
- `assets/styles.css`: estilos solicitados (no blanco y negro).

## Instalación

1. Inicia Apache y MySQL.
2. Abre `http://127.1.1.1/phpmyadmin` (o `http://localhost/phpmyadmin`).
3. Crea la base importando `db/schema.sql`:
   - En phpMyAdmin elige **Importar**.
   - Selecciona el archivo y ejecuta. Se creará la base `itech_event`.
4. Ajusta credenciales en `config/Database.php` si tu usuario/clave es distinto.
5. Coloca la carpeta dentro de `C:\wamp64\www\parcial3` y visita `http://localhost/parcial3/public/index.php`.

## Validaciones implementadas

- Campos obligatorios: nombre, apellido, edad, sexo, país, nacionalidad, tema, correo/celular (según preferencia) e indicación de contacto.
- Edad limitada entre 15 y 90.
- Nombres y apellidos se guardan con la primera letra en mayúscula.
- Verificación de país y tema contra la base.
- Al menos un medio de contacto (correo/celular) debe seleccionarse y, si se elige, se valida el formato del dato ingresado.

## Reporte

El archivo `public/report.php` consulta la vista `vw_registration_report` para mostrar todas las inscripciones, con fecha y canales de contacto. Hay un enlace desde el formulario para acceder al reporte.

## Personalización

- Agrega países o temas nuevos insertando filas en `countries` o `interest_topics`.
- Cambia el footer o la paleta en `assets/styles.css`.

