<?php
/**
 * Legacy Settings Page - Now managed by Admin Dashboard
 * This file is kept for backward compatibility.
 *
 * @package DigitalBridge Core
 * @deprecated Use DBCORE_Admin_Dashboard instead
 */
class DBCORE_Settings_Page {

	public static function init() {
		/* Disable old menu registration - managed by DBCORE_Admin_Dashboard */
	}

	public static function add_menu() {
		/* Menu is now managed by Dashboard */
	}

	public static function register_settings() {
		/* Settings are now registered in Dashboard */
	}
}