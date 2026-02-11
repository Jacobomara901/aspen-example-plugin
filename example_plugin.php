<?php

require_once ROOT_DIR . '/sys/Plugins/AspenPlugin.php';

/**
 * Example Plugin for Aspen Discovery
 * Demonstrates various plugin capabilities
 * 
 * Metadata is defined in plugin.yaml.
 * Hook methods are automatically detected by the system.
 */
class ExamplePlugin extends AspenPlugin {

	/**
	 * JavaScript files to inject
	 */
	public function getJavaScriptFiles(): array {
		return ['js/example.js'];
	}

	/**
	 * CSS files to inject
	 */
	public function getCssFiles(): array {
		return ['css/example.css'];
	}

	/**
	 * Called when the plugin is installed
	 */
	public function onInstall(): void {
		$this->log("Example Plugin installed successfully", Logger::LOG_NOTICE);
	}

	/**
	 * Called when the plugin is uninstalled
	 */
	public function onUninstall(): void {
		$this->log("Example Plugin uninstalled", Logger::LOG_NOTICE);
	}

	/**
	 * Called when the plugin is enabled
	 */
	public function onEnable(): void {
		$this->log("Example Plugin enabled", Logger::LOG_DEBUG);
	}

	/**
	 * Called when the plugin is disabled
	 */
	public function onDisable(): void {
		$this->log("Example Plugin disabled", Logger::LOG_DEBUG);
	}

	/**
	 * Hook: inject JavaScript
	 */
	public function injectJavaScript(array $data): ?string {
		// Example: Add custom JavaScript to all pages
		return "
			console.log('Example Plugin loaded');
			
			// Add a custom function
			window.ExamplePlugin = {
				showWelcome: function() {
					var message = '" . addslashes($this->getConfigValue('welcomeText', 'Welcome to Aspen Discovery!')) . "';
					if ('" . ($this->getConfigValue('enableWelcomeMessage', false) ? 'true' : 'false') . "' === 'true') {
						console.log(message);
					}
				}
			};
			
			// Initialize when DOM is ready
			document.addEventListener('DOMContentLoaded', function() {
				window.ExamplePlugin.showWelcome();
			});
		";
	}

	/**
	 * Hook: inject CSS
	 */
	public function injectCSS(array $data): ?string {
		// Example: Add custom CSS
		return "
			.example-plugin-highlight {
				background-color: #fffacd;
				border: 1px solid #ffd700;
				padding: 5px;
				border-radius: 3px;
			}
			
			.example-plugin-banner {
				background: linear-gradient(90deg, #4CAF50, #45a049);
				color: white;
				padding: 10px;
				text-align: center;
				font-weight: bold;
			}
		";
	}
} 