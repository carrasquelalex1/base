# Herramienta de Análisis de Datos con Lenguaje Natural

## Descripción

Esta es una herramienta web desarrollada en PHP que permite a los usuarios interactuar con bases de datos (MySQL/MariaDB o PostgreSQL) o archivos de datos (CSV, Excel) utilizando preguntas en lenguaje natural. La aplicación utiliza la API de Google Gemini para traducir las preguntas a consultas SQL o para analizar directamente los datos de los archivos, mostrando los resultados de manera clara y organizada.

## Funcionalidades Principales

### Conexión a Base de Datos
*   **Soporte para múltiples bases de datos:**
    *   MySQL/MariaDB y PostgreSQL
    *   Almacenamiento seguro de credenciales en la sesión del usuario
    *   Interfaz intuitiva para conexión/desconexión

*   **Análisis de Archivos:**
    *   Soporte para archivos CSV y Excel (XLS/XLSX)
    *   Procesamiento automático de múltiples hojas en archivos Excel
    *   Visualización clara de los resultados del análisis

*   **Traducción de Lenguaje Natural:**
    *   Integración con la API de Google Gemini (modelo `gemini-1.5-flash-latest`)
    *   Para bases de datos: Traduce preguntas a consultas SQL
    *   Para archivos: Analiza el contenido y responde preguntas sobre los datos

*   **Visualización de Datos:**
    *   Resultados tabulares para consultas SQL
    *   Respuestas formateadas para análisis de archivos
    *   Visualización del esquema de la base de datos

*   **Gestión de Archivos:**
    *   Carga segura de archivos
    *   Procesamiento temporal en el servidor
    *   Limpieza automática de archivos temporales

*   **Archivos del Proyecto:**
    *   `index.php`: Página principal con los formularios de conexión y consulta
    *   `analizar_archivo.php`: Procesa archivos CSV/Excel y los analiza con IA
    *   `disconnect.php`: Cierra la sesión y las conexiones de forma segura

## Configuración y Uso

### Para Bases de Datos:
1.  **Conexión a la base de datos:**
    *   Completa el formulario de conexión con los datos de tu servidor
    *   La aplicación recordará tu conexión durante la sesión
    *   Usa el botón de desconexión para cerrar la sesión de forma segura

2.  **Realizar consultas:**
    *   Ingresa tu pregunta en lenguaje natural
    *   La aplicación generará y ejecutará la consulta SQL correspondiente
    *   Los resultados se mostrarán en una tabla interactiva

### Para Archivos:
1.  **Carga de archivos:**
    *   Selecciona un archivo CSV o Excel (XLS/XLSX)
    *   Ingresa tu pregunta sobre los datos del archivo
    *   La aplicación analizará el contenido y generará una respuesta

### Configuración Requerida:
*   **Clave de API de Google AI:** Necesaria para el procesamiento de lenguaje natural. Obtén una en [Google AI Studio](https://aistudio.google.com/app/apikey)
*   **La clave de API** se guarda en la sesión para no tener que introducirla repetidamente

## Requisitos del Sistema

### Servidor Web
*   **Servidor:** Apache, Nginx, o similar
*   **PHP:** Versión 7.4 o superior
*   **Espacio en disco:** Suficiente para almacenar temporalmente los archivos subidos

### Extensiones PHP Requeridas
*   **Para bases de datos:**
    *   `pdo`: Para la conexión a la base de datos
    *   `pdo_mysql` o `pdo_pgsql`: Dependiendo de la base de datos que utilices
*   **Para archivos:**
    *   `fileinfo`: Para la validación de tipos de archivo
    *   `zip`: Para manejar archivos Excel (XLSX)
    *   `xml`: Requerido por PhpSpreadsheet
*   **General:**
    *   `curl`: Para realizar las llamadas a la API de Google
    *   `json`: Para el manejo de respuestas JSON

### Dependencias
*   **PhpSpreadsheet:** Para el manejo de archivos Excel
  ```bash
  composer require phpoffice/phpspreadsheet
  ```

### Instalación
1. Clona o descarga el repositorio en el directorio raíz de tu servidor (p. ej., `/var/www/html/`)
2. Instala las dependencias con Composer:
   ```bash
   composer install
   ```
3. Asegúrate de que el directorio tenga los permisos adecuados para la escritura de archivos temporales
4. Accede a la aplicación a través de tu navegador web

## Limitaciones
*   Para archivos grandes, el rendimiento puede verse afectado
*   Los archivos Excel solo procesarán las primeras 100 filas de cada hoja
*   Se recomienda usar archivos menores a 10MB para un mejor rendimiento