<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('INSTALL', true);
define('ROOT_PATH', str_replace('\\', '/',dirname(__FILE__)).'/');

header('Content-Type: text/plain; charset=UTF-8');

echo "=== Test AJAX ===\n\n";

try {
    echo "1. Cargando GeneralFunctions...\n";
    require_once(ROOT_PATH . 'includes/GeneralFunctions.php');
    echo "   OK\n\n";
    
    echo "2. Cargando MySQLi class...\n";
    require_once(ROOT_PATH . 'includes/classes/class.MySQLi.php');
    echo "   OK\n\n";
    
    echo "3. Conectando a DB...\n";
    $db = new DB_MySQLi(false);
    if (mysqli_connect_error()) {
        echo "   ERROR: " . mysqli_connect_error() . "\n";
        exit;
    }
    echo "   OK\n\n";
    
    echo "4. Leyendo install.sql...\n";
    $sql = file_get_contents('install.sql');
    echo "   OK (" . strlen($sql) . " bytes)\n\n";
    
    echo "5. Ejecutando multi_query...\n";
    ob_start();
    $result = $db->multi_query(str_replace("prefix_", "uni1_", $sql));
    $output = ob_get_clean();
    
    if (!$result) {
        echo "   ERROR en multi_query\n";
        var_dump($db->error);
    } else {
        echo "   OK\n";
    }
    
    if (!empty($output)) {
        echo "   WARNINGS/ERRORS en output:\n" . substr($output, 0, 500) . "\n";
    }
    
    echo "\n6. Verificando config.php...\n";
    $config_sample = file_get_contents(ROOT_PATH."includes/config.sample.php");
    echo "   config.sample.php OK (" . strlen($config_sample) . " bytes)\n";
    
} catch (Exception $e) {
    echo "EXCEPTION: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}

echo "\n=== Fin test ===\n";
?>

