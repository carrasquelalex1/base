# Herramienta de Consulta de Base de Datos con Lenguaje Natural

## Descripción

Esta es una herramienta web desarrollada en PHP que permite a los usuarios interactuar con una base de datos (MySQL/MariaDB o PostgreSQL) utilizando preguntas en lenguaje natural. La aplicación traduce la pregunta del usuario a una consulta SQL válida utilizando la API de Google Gemini, la ejecuta en la base de datos y muestra los resultados.

## Funcionalidades Principales

*   **Conexión a Base de Datos:**
    *   Permite la conexión a bases de datos MySQL/MariaDB y PostgreSQL.
    *   Guarda las credenciales de conexión en la sesión del usuario para una experiencia persistente.
    *   Incluye un botón para desconectar y eliminar los datos de la sesión.

*   **Traducción de Lenguaje Natural a SQL:**
    *   El usuario introduce una pregunta (ej. "¿Cuántos usuarios se registraron el mes pasado?").
    *   La aplicación envía la pregunta, junto con el esquema de la base de datos, a la API de Google Gemini (modelo `gemini-1.5-flash-latest`).
    *   Recibe y muestra la consulta SQL generada por la IA.

*   **Ejecución y Visualización de Resultados:**
    *   Ejecuta automáticamente la consulta SQL generada en la base de datos conectada.
    *   Muestra los resultados en una tabla HTML estilizada.
    *   Maneja los casos en que la consulta no devuelve resultados.

*   **Introspección de Esquema:**
    *   Al conectarse, la herramienta analiza y extrae el esquema de la base de datos (tablas, columnas y relaciones).
    *   Muestra el esquema detallado en una sección desplegable para referencia del usuario.

*   **Archivos del Proyecto:**
    *   `index.php`: Contiene toda la lógica de la aplicación, desde el formulario de conexión hasta la interfaz de consulta y la comunicación con la API.
    *   `disconnect.php`: Script simple que destruye la sesión del usuario, cerrando la conexión a la base de datos de forma segura.

## Configuración y Uso

1.  **Clave de API de Google AI:** Para que la funcionalidad de traducción funcione, necesitas una clave de API de Google AI. Puedes obtenerla en [Google AI Studio](https://aistudio.google.com/app/apikey).
2.  **Interfaz de Consulta:** Una vez conectado a la base de datos, aparecerá un campo para introducir tu clave de API. Esta clave se guarda en la sesión para no tener que introducirla repetidamente.

## Requisitos Locales

Para ejecutar este proyecto localmente, es necesario tener un entorno de servidor web con PHP.

*   **Servidor:** Apache, Nginx, o similar.
*   **PHP:** Versión 7.4 o superior.
*   **Extensiones de PHP:**
    *   `pdo`: Para la conexión a la base de datos.
    *   `pdo_mysql` o `pdo_pgsql`: Dependiendo de la base de datos que desees utilizar.
    *   `curl`: Para realizar las llamadas a la API de Google.
*   **Instalación:** Coloca los archivos del proyecto en el directorio raíz de tu servidor (p. ej., `/var/www/html/`).