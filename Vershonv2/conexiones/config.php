<?php


// Al principio de config.php
define('BASE_URL', '/Vershonv2/'); // Ajusta si tu proyecto está en otra carpeta

class Database
{
    private $host = 'localhost';
    private $db_name = 'shopnos';
    private $username = 'root';
    private $password = '';
    private $port = 3306;
    private $charset = 'utf8mb4';
    public $conn;

    // Configuración para mostrar errores en consola
    private $debug_mode = true;

    public function getConnection()
    {
        $this->conn = null;

        try {
            // DSN completo con opciones optimizadas
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset={$this->charset}";

            // Opciones PDO para mejor rendimiento y seguridad
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$this->charset}",
                PDO::MYSQL_ATTR_FOUND_ROWS => true
            ];

            $this->conn = new PDO($dsn, $this->username, $this->password, $options);

            // Mostrar éxito en consola
            if ($this->debug_mode) {
                $this->logToConsole("✅ Conexión exitosa a MySQL {$this->db_name}", 'success');
            }

        } catch (PDOException $exception) {
            // Manejo detallado de errores
            $this->handleError($exception);
        }

        return $this->conn;
    }

    /**
     * Maneja los errores de PDO y los muestra en consola
     */
    private function handleError(PDOException $exception)
    {
        $error_code = $exception->getCode();
        $error_message = $exception->getMessage();

        // Detectar tipo de error específico
        $error_type = $this->detectErrorType($error_code, $error_message);

        // Log detallado para consola
        $error_output = [
            'timestamp' => date('Y-m-d H:i:s'),
            'type' => $error_type,
            'code' => $error_code,
            'message' => $error_message,
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString()
        ];

        // Mostrar en consola (STDERR)
        $this->logToConsole(json_encode($error_output, JSON_PRETTY_PRINT), 'error');

        // También escribir en archivo de log
        $this->writeToLogFile($error_output);

        // En producción, no mostrar detalles al usuario
        if ($this->debug_mode) {
            die("<pre>❌ Error de Base de Datos:\n" . json_encode($error_output, JSON_PRETTY_PRINT) . "</pre>");
        } else {
            die("Error de conexión a la base de datos. Contacte al administrador.");
        }
    }

    /**
     * Detecta el tipo específico de error MySQL
     */
    private function detectErrorType($code, $message)
    {
        $error_patterns = [
            'connection_refused' => [
                'pattern' => '/Connection refused|Could not connect/i',
                'message' => 'Servidor MySQL no disponible o no responde'
            ],
            'access_denied' => [
                'pattern' => '/Access denied|Access denied for user/i',
                'message' => 'Credenciales incorrectas'
            ],
            'database_not_found' => [
                'pattern' => '/Unknown database/i',
                'message' => 'La base de datos no existe'
            ],
            'host_not_found' => [
                'pattern' => '/Unknown MySQL server host/i',
                'message' => 'Host no encontrado'
            ],
            'syntax_error' => [
                'pattern' => '/You have an error in your SQL syntax/i',
                'message' => 'Error de sintaxis SQL'
            ],
            'table_not_found' => [
                'pattern' => '/Table.*doesn\'t exist/i',
                'message' => 'Tabla no encontrada'
            ],
            'duplicate_entry' => [
                'pattern' => '/Duplicate entry/i',
                'message' => 'Entrada duplicada'
            ],
            'foreign_key' => [
                'pattern' => '/Foreign key constraint fails/i',
                'message' => 'Error de clave foránea'
            ],
            'timeout' => [
                'pattern' => '/MySQL server has gone away|Connection timed out/i',
                'message' => 'Timeout de conexión'
            ]
        ];

        foreach ($error_patterns as $type => $data) {
            if (preg_match($data['pattern'], $message)) {
                return $data['message'];
            }
        }

        return "Error MySQL: " . $message;
    }

    /**
     * Envía logs a la consola (STDERR)
     */
    private function logToConsole($message, $level = 'info')
    {
        $log_entry = sprintf(
            "[%s] [%s] %s\n",
            date('Y-m-d H:i:s'),
            strtoupper($level),
            $message
        );

        // Enviar a STDERR para que aparezca en logs de Apache/nginx
        error_log($log_entry);

        // Si estamos en CLI, mostrar también en STDOUT
        if (php_sapi_name() === 'cli') {
            echo $log_entry;
        }
    }

    /**
     * Escribe errores en archivo de log
     */
    private function writeToLogFile($error_data)
    {
        $log_dir = __DIR__ . '/logs';

        // Crear directorio de logs si no existe
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }

        $log_file = $log_dir . '/mysql_errors_' . date('Y-m-d') . '.log';

        $log_entry = sprintf(
            "[%s] %s\n%s\n%s\n\n",
            date('Y-m-d H:i:s'),
            $error_data['type'],
            $error_data['message'],
            $error_data['trace']
        );

        file_put_contents($log_file, $log_entry, FILE_APPEND);
    }

    /**
     * Método para probar la conexión
     */
    public function testConnection()
    {
        try {
            $conn = $this->getConnection();
            if ($conn) {
                $stmt = $conn->query("SELECT VERSION() as version, DATABASE() as database_name");
                $result = $stmt->fetch();

                $this->logToConsole("MySQL Version: " . $result['version'], 'info');
                $this->logToConsole("Database: " . $result['database_name'], 'info');

                return true;
            }
        } catch (Exception $e) {
            $this->handleError($e);
            return false;
        }
    }
}

// Archivo de configuración adicional para Redis (opcional)
class RedisCache
{
    private $redis;
    private $host = 'localhost';
    private $port = 6379;

    public function __construct()
    {
        try {
            $this->redis = new Redis();
            $this->redis->connect($this->host, $this->port);
            $this->logToConsole("✅ Redis conectado en {$this->host}:{$this->port}", 'success');
        } catch (Exception $e) {
            $this->logToConsole("❌ Redis error: " . $e->getMessage(), 'error');
        }
    }

    private function logToConsole($message, $level)
    {
        error_log(sprintf("[%s] [REDIS] [%s] %s\n", date('Y-m-d H:i:s'), strtoupper($level), $message));
    }
}
/*
// --- LÓGICA DE EJECUCIÓN ---

try {
    // 1. Intentar crear la instancia
    $db = new Database();

    // 2. Intentar obtener la conexión
    $conn = $db->getConnection();

    if ($conn) {
        echo "
        <div style='font-family: sans-serif; padding: 20px; border: 2px solid #28a745; background: #d4edda; color: #155724; border-radius: 8px;'>
            <h2 style='margin-top:0;'>Conexión Exitosa</h2>
            <p>Se ha establecido el vínculo con la base de datos <strong>shopnos</strong> correctamente.</p>
            <ul>
                <li><strong>Host:</strong> localhost</li>
                <li><strong>Usuario:</strong> root</li>
            </ul>
        </div>";
    }
} catch (Exception $e) {
    // Este bloque atrapará cualquier error que no haya sido manejado internamente
    echo "
    <div style='font-family: sans-serif; padding: 20px; border: 2px solid #dc3545; background: #f8d7da; color: #721c24; border-radius: 8px;'>
        <h2 style='margin-top:0;'> Error Crítico</h2>
        <p>No se pudo procesar la solicitud de conexión.</p>
        <pre style='background: #fff; padding: 10px; border-radius: 4px;'>" . $e->getMessage() . "</pre>
    </div>";
}*/
?>