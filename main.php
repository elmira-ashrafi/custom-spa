<?php 

/**
 * Plugin Name: custom spa
 * plugin author: mailto:atta.ashrafi3554@gmail.com
 * Description: simple spa rendering for wordpress front view
*/
 
if( ! defined("ABSPATH") ) exit;

// define constants
define( "SPA_PATH", plugin_dir_path(__FILE__) );
define( "SPA_URL", plugin_dir_url(__FILE__) );
define( "SPA_INC", SPA_PATH . 'inc/' );
define( "SPA_TMP", SPA_PATH . 'tmp/' );
define( "SPA_ASSETS_PATH", SPA_PATH . 'assets/' );
define( "SPA_ASSETS_URL", SPA_URL . 'assets/' );

// require inc files
require_once SPA_INC . 'plugin-core.php';
require_once SPA_INC . 'request-helper.php';
require_once SPA_INC . 'dom-helper.php';
require_once SPA_INC . 'fs-helper.php';
require_once SPA_INC . 'activator.php';
require_once SPA_INC . 'deactivator.php';
require_once SPA_INC . 'template-loader.php';

// activation / deactivation hooks
register_activation_hook( __FILE__, array('Spa_activator', 'activate') );
register_deactivation_hook( __FILE__, array('Spa_deactivator', 'deactivate') );

// run core plugin
function spa_run_plugin() {
    $spa_plugin = new SPA_PLUGIN();
    $spa_plugin->run();
}

spa_run_plugin();