<?php
/**
 * Auto-instalador xNova Revolution
 * Se ejecuta una sola vez si no existe config.php
 */

define('INSTALL', true);
define('ROOT_PATH', str_replace('\\', '/',dirname(__FILE__)).'/');

// Si ya existe config.php, no hacer nada
if(file_exists(ROOT_PATH.'includes/config.php')) {
	exit("Ya instalado.\n");
}

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', 0);

// Valores por defecto
$config = array(
	'host' => 'db',
	'port' => 3306,
	'user' => 'xnova',
	'userpw' => 'xnova',
	'databasename' => 'xnova',
	'prefix' => 'prefix_',
	'lang' => 'es'
);

echo "=== xNova Auto Installer ===\n";
echo "Conectando a: {$config['host']}:{$config['port']}\n";

// Preparar GLOBALS para DB_MySQLi
$GLOBALS['database'] = $config;

require_once(ROOT_PATH . 'includes/GeneralFunctions.php');
require_once(ROOT_PATH . 'includes/classes/class.MySQLi.php');

try {
	// Conectar
	$db = new DB_MySQLi(false);
	if (mysqli_connect_error()) {
		echo "ERROR conexión: " . mysqli_connect_error() . "\n";
		exit(1);
	}
	echo "✓ Conexión OK\n";

	// Crear tablas desde install.sql
	echo "Creando tablas...\n";
	ob_start();
	$db->multi_query(str_replace("prefix_", $config['prefix'], file_get_contents(ROOT_PATH.'install.sql')));
	$output = ob_get_clean();
	
	if (!empty($output)) {
		echo "⚠ Warnings en DB (ignorados):\n";
		echo substr($output, 0, 200) . "\n";
	}
	echo "✓ Tablas creadas\n";

	// Crear config.php
	echo "Generando config.php...\n";
	$config_content = sprintf(
		file_get_contents(ROOT_PATH."includes/config.sample.php"),
		$config['host'],
		$config['port'],
		$config['user'],
		$config['userpw'],
		$config['databasename'],
		$config['prefix'],
		mt_rand(1000, 9999999999)
	);
	
	file_put_contents(ROOT_PATH."includes/config.php", $config_content);
	echo "✓ config.php generado\n";

	// Crear usuario admin
	echo "Creando usuario admin...\n";
	require_once(ROOT_PATH . 'includes/config.php');
	require_once(ROOT_PATH . 'includes/constants.php');

	$admin_user = 'admin';
	$admin_pass = 'admin123';
	$admin_email = 'admin@localhost';
	$md5pass = md5($admin_pass);

	$db->query("INSERT INTO ".USERS." SET 
		`id`                = '1',
		`username`          = '".$admin_user."',
		`email`             = '".$admin_email."',
		`email_2`           = '".$admin_email."',
		`ip_at_reg`         = '127.0.0.1',
		`lang`              = 'es',
		`raza`              = '0',
		`authlevel`         = '3',
		`rights`            = '',
		`id_planet`         = '1',
		`universe`          = '1',
		`galaxy`            = '1',
		`system`            = '1',
		`planet`            = '1',
		`register_time`     = '".time()."',
		`password`          = '".$md5pass."'
	");
	
	echo "✓ Usuario admin creado (usuario: admin, pass: admin123)\n";

	// Crear planeta inicial
	echo "Creando planeta inicial...\n";
	$db->query("INSERT INTO ".PLANETS." SET 
		`id`		= '1',
		`name`		= 'Capital',
		`id_owner`	= '1',
		`universe`	= '1',
		`galaxy`	= '1',
		`system`	= '1',
		`planet`	= '1',
		`planet_type`	= '1',
		`image`		= 'dschjungelplanet05',
		`diameter`	= '12800',
		`field_max`	= '163',
		`temp_min`	= '-17',
		`temp_max`	= '23',
		`metal_max`	= '100000',
		`crystal_max`	= '100000',
		`deuterium_max`	= '100000',
		`energy_max`	= '100000',
		`metal`		= '500',
		`crystal`	= '300',
		`deuterium`	= '100'
	");
	echo "✓ Planeta inicial creado\n";

	echo "\n=== INSTALACIÓN COMPLETA ===\n";
	echo "Accede a: http://localhost:8080\n";
	echo "Usuario: admin\n";
	echo "Contraseña: admin123\n";
	
} catch (Exception $e) {
	echo "ERROR: " . $e->getMessage() . "\n";
	exit(1);
}
?>
