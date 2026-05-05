<?php
/**
 * Import Logger
 * Tracks progress, errors, warnings, and success messages during import.
 *
 * @package DigitalBridge Core
 */
class DBCORE_Import_Logger {
	private static $logs = array();
	private static $start_time = 0;

	public static function init() {
		self::$start_time = microtime( true );
		self::$logs = array();
	}

	public static function info( $message, $data = array() ) {
		self::$logs[] = array(
			'type'    => 'info',
			'message' => $message,
			'data'    => $data,
			'time'    => microtime( true ) - self::$start_time,
			'timestamp' => current_time( 'mysql' ),
		);
	}

	public static function success( $message, $data = array() ) {
		self::$logs[] = array(
			'type'    => 'success',
			'message' => $message,
			'data'    => $data,
			'time'    => microtime( true ) - self::$start_time,
			'timestamp' => current_time( 'mysql' ),
		);
	}

	public static function warning( $message, $data = array() ) {
		self::$logs[] = array(
			'type'    => 'warning',
			'message' => $message,
			'data'    => $data,
			'time'    => microtime( true ) - self::$start_time,
			'timestamp' => current_time( 'mysql' ),
		);
	}

	public static function error( $message, $data = array() ) {
		self::$logs[] = array(
			'type'    => 'error',
			'message' => $message,
			'data'    => $data,
			'time'    => microtime( true ) - self::$start_time,
			'timestamp' => current_time( 'mysql' ),
		);
	}

	public static function get_logs() {
		return self::$logs;
	}

	public static function get_summary() {
		$counts = array( 'info' => 0, 'success' => 0, 'warning' => 0, 'error' => 0 );
		foreach ( self::$logs as $log ) {
			if ( isset( $counts[ $log['type'] ] ) ) {
				$counts[ $log['type'] ]++;
			}
		}
		$counts['total_time'] = round( microtime( true ) - self::$start_time, 2 );
		return $counts;
	}

	public static function get_last_error() {
		$errors = array_filter( self::$logs, function( $log ) {
			return 'error' === $log['type'];
		} );
		return end( $errors );
	}
}
