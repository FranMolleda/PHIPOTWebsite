<?php

/**
 * Plugin Name: BugMonitor Loader
 */

class Bug_Monitor_Loader {

	public static function load(){            
		$plugins = get_option('active_plugins');
		$plugin_file = '/homepages/33/d999033631/htdocs/clickandbuilds/PHIPOTWebsite/wp-content/plugins/bug-monitor/main.php';
		if (in_array('bug-monitor/main.php', (array)$plugins) && file_exists($plugin_file)){
			include_once $plugin_file;
		}
	}
}
Bug_Monitor_Loader::load();
?>
