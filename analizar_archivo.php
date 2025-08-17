<?php
session_start();

// Habilitar reporte de errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verificar si se recibió un archivo
if (!isset($_FILES['spreadsheet_file']) || $_FILES['spreadsheet_file']['error'] !== UPLOAD_ERR_OK) {
    die('Error: No se ha subido ningún archivo o hubo un error en la carga.');
}

// Verificar si se proporcionó la API key
if (empty($_POST['api_key'])) {
    die('Error: Se requiere una API key de Google AI.');
}

// Verificar si se proporcionó una consulta
if (empty($_POST['file_query'])) {
    die('Error: Por favor, escribe una pregunta sobre los datos.');
}

$api_key = $_POST['api_key'];
$user_query = $_POST['file_query'];
$file = $_FILES['spreadsheet_file'];
$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

// Guardar la API key en la sesión para futuras consultas
$_SESSION['api_key'] = $api_key;

// Validar la extensión del archivo
$allowed_extensions = ['csv', 'xls', 'xlsx'];
if (!in_array($file_extension, $allowed_extensions)) {
    die('Error: Formato de archivo no soportado. Por favor, sube un archivo CSV o Excel (XLS/XLSX).');
}

// Función para analizar el archivo con la API de Gemini
function analyze_file_with_gemini($file_path, $query, $api_key) {
    // Leer el contenido del archivo
    $file_content = file_get_contents($file_path);
    
    // Si es un archivo binario (Excel), codificamos en base64
    $file_data = (in_array(pathinfo($file_path, PATHINFO_EXTENSION), ['xls', 'xlsx'])) 
        ? base64_encode($file_content)
        : $file_content;
    
    // Configurar los datos para la API
    $api_url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key=' . $api_key;
    
    // Crear el mensaje para la IA
    $prompt = "A continuación se muestran los datos de un archivo. Por favor, analízalos y responde a la siguiente pregunta:\n\n";
    $prompt .= "Pregunta: {$query}\n\n";
    $prompt .= "Datos del archivo:\n";
    
    // Si es CSV, incluimos el contenido directamente
    if (pathinfo($file_path, PATHINFO_EXTENSION) === 'csv') {
        $prompt .= $file_data;
    } else {
        $prompt .= "[Archivo Excel procesado - se incluirá como datos estructurados]\n";
    }
    
    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ]
    ];
    
    // Si es Excel, podemos intentar procesarlo para dar más contexto
    if (in_array(pathinfo($file_path, PATHINFO_EXTENSION), ['xls', 'xlsx'])) {
        try {
            require 'vendor/autoload.php';
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file_path);
            $sheet_data = [];
            
            foreach ($spreadsheet->getSheetNames() as $sheet_name) {
                $worksheet = $spreadsheet->getSheetByName($sheet_name);
                $sheet_array = $worksheet->toArray();
                
                // Limitar la cantidad de filas para no exceder los límites de la API
                $sheet_array = array_slice($sheet_array, 0, 100);
                
                $sheet_data[] = [
                    'sheet_name' => $sheet_name,
                    'data' => $sheet_array
                ];
            }
            
            // Agregar los datos estructurados al prompt
            $data['contents'][0]['parts'][0]['text'] .= "\n\nEstructura del archivo Excel:\n";
            $data['contents'][0]['parts'][0]['text'] .= json_encode($sheet_data, JSON_PRETTY_PRINT);
            
        } catch (Exception $e) {
            // Si hay un error al procesar el Excel, continuar con el análisis básico
            $data['contents'][0]['parts'][0]['text'] .= "\n\nNo se pudo procesar completamente el archivo Excel. Respuesta basada en análisis limitado.";
        }
    }
    
    // Realizar la solicitud a la API
    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // En producción, usa true con certificados adecuados
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);
    
    if ($curl_error) {
        throw new Exception("Error en la conexión: " . $curl_error);
    }
    
    if ($http_code !== 200) {
        throw new Exception("Error en la API: Código HTTP $http_code. Respuesta: $response");
    }
    
    $result = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Error al decodificar la respuesta JSON de la API.");
    }
    
    if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        throw new Exception("Estructura de respuesta inesperada de la API.");
    }
    
    return $result['candidates'][0]['content']['parts'][0]['text'];
}

// Directorio temporal para almacenar el archivo subido
$upload_dir = sys_get_temp_dir();
$target_file = $upload_dir . '/' . basename($file['name']);

// Mover el archivo subido al directorio temporal
if (!move_uploaded_file($file['tmp_name'], $target_file)) {
    die('Error al mover el archivo subido.');
}

try {
    // Analizar el archivo con Gemini
    $analysis_result = analyze_file_with_gemini($target_file, $user_query, $api_key);
    
    // Mostrar los resultados
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Análisis de Archivo</title>
        <!-- Materialize CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
        <!-- Materialize Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <style>
            body { padding: 20px; }
            .card { margin-top: 20px; }
            pre { white-space: pre-wrap; }
        </style>
    </head>
    <body>
        <div class="container">
            <h4>Resultados del Análisis</h4>
            
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Archivo: <?php echo htmlspecialchars($file['name']); ?></span>
                    <p><strong>Pregunta:</strong> <?php echo htmlspecialchars($user_query); ?></p>
                </div>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <span class="card-title">Respuesta:</span>
                    <div style="margin-top: 15px; padding: 10px; background-color: #f5f5f5; border-radius: 4px;">
                        <?php echo nl2br(htmlspecialchars($analysis_result)); ?>
                    </div>
                </div>
            </div>
            
            <div class="center-align" style="margin-top: 30px;">
                <a href="index.php" class="btn waves-effect waves-light">
                    <i class="material-icons left">arrow_back</i> Volver al inicio
                </a>
            </div>
        </div>
        
        <!-- Materialize JavaScript -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    </body>
    </html>
    <?php
    
} catch (Exception $e) {
    // Eliminar el archivo temporal en caso de error
    @unlink($target_file);
    die('Error al procesar el archivo: ' . $e->getMessage());
} finally {
    // Asegurarse de eliminar el archivo temporal
    @unlink($target_file);
}
?>
