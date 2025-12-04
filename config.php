<?php
// config.php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ToDoListDB');
define('DB_USER', 'admin');
define('DB_PASS', 'admin123');

function obtenerConexion() {
    try {
        $conexion = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conexion;
    } catch (PDOException $e) {
        echo "Error de conexión: " . $e->getMessage();
        exit;
    }
}

// Footer del proyecto (personalizable)
if (!defined('PROJECT_FOOTER_STARTED')) {
    define('PROJECT_FOOTER_STARTED', true);

    // Footer con posición fija abajo y espacio en body para evitar solapamiento
    $PROJECT_FOOTER_HTML = '<style>body{padding-bottom:70px !important;}</style>'
        . '<footer class="site-footer" style="position:fixed; left:0; right:0; bottom:0; z-index:9999; padding:12px 0; background:transparent; color:#cbd5e1;">'
        . '<div style="max-width:1200px; margin:0 auto; padding:0 20px; text-align:center;">'
        . '<p style="margin:0; font-size:0.95em;">' . ' Hugo Cortés Rosado — Módulo: Desarrollo Web en Entorno Servidor (DWES) &copy; </p>'
        . '</div></footer>';

    ob_start();

    register_shutdown_function(function() use ($PROJECT_FOOTER_HTML) {
        $output = @ob_get_clean();
        if ($output === false) {
            return;
        }

        // Insertar el footer antes de </body></html> si existe, si no añadir al final
        if (stripos($output, '</body>') !== false) {
            $output = preg_replace('/\s*<\/body>\s*<\/html>\s*$/i', $PROJECT_FOOTER_HTML . "\n</body>\n</html>", $output, 1, $count);
            if (empty($count)) {
                $output = str_ireplace('</body>', $PROJECT_FOOTER_HTML . '</body>', $output);
            }
        } else {
            $output .= $PROJECT_FOOTER_HTML;
        }

        echo $output;
    });
}
?>
