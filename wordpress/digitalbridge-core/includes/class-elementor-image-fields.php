<?php
/**
 * Elementor Image Fields Bridge for DigitalBridge
 * Adds image fields to Elementor widgets for full replaceability.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class DBCORE_Elementor_Image_Fields {

    private static $instance = null;

    public static function get_instance() {
        if ( ! self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'elementor/element/db-hero/section_content/before_section_end', [ $this, 'add_hero_image_field' ], 10, 2 );
        add_action( 'elementor/element/db-ecosystem/section_content/before_section_end', [ $this, 'add_ecosystem_image_field' ], 10, 2 );
        add_action( 'elementor/element/db-services/section_content/before_section_end', [ $this, 'add_services_image_field' ], 10, 2 );
        add_action( 'elementor/element/db-about/section_content/before_section_end', [ $this, 'add_about_image_field' ], 10, 2 );
        add_action( 'elementor/element/db-testimonials/section_content/before_section_end', [ $this, 'add_testimonials_image_field' ], 10, 2 );
        add_action( 'elementor/element/db-case-studies/section_content/before_section_end', [ $this, 'add_case_studies_image_field' ], 10, 2 );
    }

    public function add_hero_image_field( $element, $args ) {
        $element->start_injection( [
            'at' => 'before',
            'in' => 'section_content',
        ] );
        $element->add_control(
            'hero_image_override',
            [
                'label' => __( 'Hero Image Override', 'digitalbridge-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __( 'Replace the default hero image with your own. This overrides the theme mod setting.', 'digitalbridge-core' ),
            ]
        );
        $element->end_injection();
    }

    public function add_ecosystem_image_field( $element, $args ) {
        $element->start_injection( [
            'at' => 'before',
            'in' => 'section_content',
        ] );
        $element->add_control(
            'ecosystem_image_override',
            [
                'label' => __( 'Ecosystem Image Override', 'digitalbridge-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __( 'Replace the default ecosystem visual with your own.', 'digitalbridge-core' ),
            ]
        );
        $element->end_injection();
    }

    public function add_services_image_field( $element, $args ) {
        $element->start_injection( [
            'at' => 'before',
            'in' => 'section_content',
        ] );
        $element->add_control(
            'services_image_override',
            [
                'label' => __( 'Services Image Override', 'digitalbridge-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __( 'Replace the default services section image with your own.', 'digitalbridge-core' ),
            ]
        );
        $element->end_injection();
    }

    public function add_about_image_field( $element, $args ) {
        $element->start_injection( [
            'at' => 'before',
            'in' => 'section_content',
        ] );
        $element->add_control(
            'about_image_override',
            [
                'label' => __( 'About Image Override', 'digitalbridge-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __( 'Replace the default about section image with your own.', 'digitalbridge-core' ),
            ]
        );
        $element->end_injection();
    }

    public function add_testimonials_image_field( $element, $args ) {
        $element->start_injection( [
            'at' => 'before',
            'in' => 'section_content',
        ] );
        $element->add_control(
            'testimonials_image_override',
            [
                'label' => __( 'Testimonials Image Override', 'digitalbridge-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __( 'Replace the default testimonials section image with your own.', 'digitalbridge-core' ),
            ]
        );
        $element->end_injection();
    }

    public function add_case_studies_image_field( $element, $args ) {
        $element->start_injection( [
            'at' => 'before',
            'in' => 'section_content',
        ] );
        $element->add_control(
            'case_studies_image_override',
            [
                'label' => __( 'Case Studies Image Override', 'digitalbridge-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'description' => __( 'Replace the default case studies section image with your own.', 'digitalbridge-core' ),
            ]
        );
        $element->end_injection();
    }
}

DBCORE_Elementor_Image_Fields::get_instance();
