<?php
/**
 * TITAN Mini MVC Framework
 * 
 * Titan is a simple mvc application framework for php developers.
 *
 * @author 		Turan Karatuğ - <tkaratug@hotmail.com.tr> - <www.turankaratug.com>
 * @version 	1.1.4
 * @copyright	2017
 * @license		https://opensource.org/licenses/MIT
 * @link 		https://github.com/tkaratug/titan-mvc
 */

// Constants
define('BASE_DIR', '/');
define('ROOT_DIR', realpath(dirname(__FILE__)) .'/');
define('SYSTEM_DIR', ROOT_DIR .'system/');
define('APP_DIR', ROOT_DIR .'app/');
define('PUBLIC_DIR', rtrim(BASE_DIR, '/') . '/public/');
define('VERSION', '1.1.4');
define('DIRECT', true);
define('ENVIRONMENT', 'development'); // production | development
define('ENCRYPTION_KEY', 'control-local-dev-key');

// Error Reporting
if(ENVIRONMENT == 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
	// Titan/app code is old — hide Notice/Warning noise, keep real errors
	error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED & ~E_STRICT);
	ini_set('display_errors', 1);
}

// General Functions
require_once SYSTEM_DIR . 'core/Functions.php';

// Loading core classes
require_once SYSTEM_DIR . 'core/App.php';
require_once SYSTEM_DIR . 'core/Loader.php';
require_once SYSTEM_DIR . 'core/Controller.php';
require_once SYSTEM_DIR . 'core/Model.php';

// Starting Titan
$app = new App();
