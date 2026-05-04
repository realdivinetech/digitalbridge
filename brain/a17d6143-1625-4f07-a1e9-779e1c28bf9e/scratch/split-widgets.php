<?php
/**
 * Widget Splitter Script
 * Splits the monolithic class-elementor-widgets.php into individual files.
 */

$source_file = 'c:/Users/divin/Documents/digitalbridge/wordpress/digitalbridge-core/includes/class-elementor-widgets.php';
$output_dir = 'c:/Users/divin/Documents/digitalbridge/wordpress/digitalbridge-core/includes/widgets/';

if (!file_exists($source_file)) {
    die("Source file not found: $source_file\n");
}

if (!file_exists($output_dir)) {
    mkdir($output_dir, 0755, true);
}

$content = file_get_contents($source_file);

// Find all classes extending \Elementor\Widget_Base
preg_match_all('/class (DBCORE_Widget_\w+) extends \\\\Elementor\\\\Widget_Base \{([\s\S]+?)\n\}/', $content, $matches);

$widget_classes = $matches[1];
$widget_contents = $matches[2];

foreach ($widget_classes as $index => $class_name) {
    $filename = strtolower(str_replace('DBCORE_Widget_', 'class-widget-', $class_name)) . '.php';
    $file_path = $output_dir . $filename;
    
    $file_content = "<?php\n";
    $file_content .= "/**\n";
    $file_content .= " * Elementor Widget: " . str_replace('DBCORE_Widget_', '', $class_name) . "\n";
    $file_content .= " * @package DigitalBridge Core\n";
    $file_content .= " */\n\n";
    $file_content .= "if ( ! defined( 'ABSPATH' ) ) {\n";
    $file_content .= "	exit;\n";
    $file_content .= "}\n\n";
    $file_content .= "class $class_name extends \\Elementor\\Widget_Base {" . $widget_contents[$index] . "\n}\n";
    
    file_put_contents($file_path, $file_content);
    echo "Created: $filename\n";
}

echo "Finished splitting " . count($widget_classes) . " widgets.\n";
