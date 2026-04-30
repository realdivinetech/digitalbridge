<?php
/**
 * Elementor Widget Bridge for DigitalBridge
 * Registers theme sections as native Elementor widgets.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class DBCORE_Elementor_Widgets {

    private static $instance = null;

    public static function get_instance() {
        if ( ! self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        add_action( 'elementor/elements/categories_registered', [ $this, 'register_categories' ] );
    }

    public function register_categories( $elements_manager ) {
        $elements_manager->add_category(
            'digitalbridge',
            [
                'title' => __( 'DigitalBridge Sections', 'digitalbridge-core' ),
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    public function register_widgets( $widgets_manager ) {
        /* Define sections to bridge */
        $sections = [
            'hero'         => 'Hero Section',
            'ecosystem'    => 'Ecosystem Section',
            'services'     => 'Services Section',
            'about'        => 'About Section',
            'testimonials' => 'Testimonials Section',
            'stats'        => 'Stats Section',
            'process'      => 'Process Section',
            'case-studies' => 'Case Studies Section'
        ];

        foreach ( $sections as $slug => $name ) {
            $this->create_widget_class( $slug, $name );
            $class_name = 'DBCORE_Widget_' . str_replace( '-', '_', $slug );
            $widgets_manager->register( new $class_name() );
        }
    }

    private function create_widget_class( $slug, $name ) {
        $class_name = 'DBCORE_Widget_' . str_replace( '-', '_', $slug );

        if ( class_exists( $class_name ) ) return;

        $eval_code = "
        class $class_name extends \\Elementor\\Widget_Base {
            public function get_name() { return 'db-$slug'; }
            public function get_title() { return __( '$name', 'digitalbridge-core' ); }
            public function get_icon() { return 'eicon-post-content'; }
            public function get_categories() { return [ 'digitalbridge' ]; }

            protected function register_controls() {
                \$this->start_controls_section(
                    'content_section',
                    [
                        'label' => __( 'Settings', 'digitalbridge-core' ),
                        'tab'   => \\Elementor\\Controls_Manager::TAB_CONTENT,
                    ]
                );

                \$this->add_control(
                    'notice',
                    [
                        'type' => \\Elementor\\Controls_Manager::RAW_HTML,
                        'raw'  => __( 'This widget renders the premium theme section. Content is managed via Customizer or Manifest.', 'digitalbridge-core' ),
                    ]
                );

                \$this->end_controls_section();
            }

            protected function render() {
                get_template_part( 'template-parts/sections/$slug' );
            }
        }";

        eval( $eval_code );
    }
}

DBCORE_Elementor_Widgets::get_instance();
