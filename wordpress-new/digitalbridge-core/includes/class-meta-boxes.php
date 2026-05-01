<?php
/**
 * Register meta boxes for custom post types with image upload support
 *
 * @package DigitalBridge Core
 */
class DBCORE_Meta_Boxes {

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_media' ) );
	}

	public static function enqueue_media( $hook ) {
		if ( 'post-new.php' !== $hook && 'post.php' !== $hook ) {
			return;
		}
		global $post;
		$db_post_types = array( 'db_book', 'db_service', 'db_testimonial', 'db_team_member', 'db_case_study', 'db_process_step', 'db_feature', 'db_stat', 'db_faq', 'db_office', 'db_roadmap_item', 'db_resource' );
		if ( ! $post || ! in_array( $post->post_type, $db_post_types, true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_add_inline_script( 'jquery', '
			jQuery(document).ready(function($){
				var file_frame;
				$(document).on("click",".dbcore-upload-image",function(e){
					e.preventDefault();
					var button = $(this);
					var input  = button.siblings(".dbcore-image-url");
					var preview = button.siblings(".dbcore-image-preview");
					if(file_frame){file_frame.open();return;}
					file_frame = wp.media({title:"Select Image",button:{text:"Use Image"},multiple:false});
					file_frame.on("select",function(){
						var attachment = file_frame.state().get("selection").first().toJSON();
						input.val(attachment.url);
						if(preview.length){preview.html("<img src=\""+attachment.url+"\" style=\"max-width:200px;height:auto;border-radius:8px;\">");}
					});
					file_frame.open();
				});
			});
		' );
	}

	public static function add_meta_boxes() {
		$meta_fields = array(
			'db_book' => array(
				array( 'id' => '_db_book_category', 'label' => __( 'Category', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_book_vol', 'label' => __( 'Volume / Edition', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_book_id', 'label' => __( 'Catalog ID', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_book_cover', 'label' => __( 'Book Cover Image', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_stat' => array(
				array( 'id' => '_db_stat_value', 'label' => __( 'Numeric Value', 'digitalbridge-core' ), 'type' => 'number' ),
				array( 'id' => '_db_stat_suffix', 'label' => __( 'Suffix (e.g. +, %)', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_stat_desc', 'label' => __( 'Description', 'digitalbridge-core' ), 'type' => 'textarea' ),
			),
			'db_testimonial' => array(
				array( 'id' => '_db_testimonial_quote', 'label' => __( 'Quote Text', 'digitalbridge-core' ), 'type' => 'textarea' ),
				array( 'id' => '_db_testimonial_author', 'label' => __( 'Author Name', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_testimonial_role', 'label' => __( 'Author Role', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_testimonial_avatar', 'label' => __( 'Author Avatar', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_team_member' => array(
				array( 'id' => '_db_team_role', 'label' => __( 'Role / Title', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_team_photo', 'label' => __( 'Team Photo', 'digitalbridge-core' ), 'type' => 'image' ),
				array( 'id' => '_db_team_bio', 'label' => __( 'Short Bio', 'digitalbridge-core' ), 'type' => 'textarea' ),
			),
			'db_case_study' => array(
				array( 'id' => '_db_case_study_client', 'label' => __( 'Client', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_case_study_result', 'label' => __( 'Result / Outcome', 'digitalbridge-core' ), 'type' => 'textarea' ),
				array( 'id' => '_db_case_study_image', 'label' => __( 'Case Study Image', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_process_step' => array(
				array( 'id' => '_db_process_number', 'label' => __( 'Step Number', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_process_icon', 'label' => __( 'Step Icon URL', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_feature' => array(
				array( 'id' => '_db_feature_desc', 'label' => __( 'Short Description', 'digitalbridge-core' ), 'type' => 'textarea' ),
				array( 'id' => '_db_feature_image', 'label' => __( 'Feature Image', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_faq' => array(
				array( 'id' => '_db_faq_answer', 'label' => __( 'Answer', 'digitalbridge-core' ), 'type' => 'textarea' ),
			),
			'db_office' => array(
				array( 'id' => '_db_office_region', 'label' => __( 'Region Type', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_office_address', 'label' => __( 'Full Address', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_office_email', 'label' => __( 'Email', 'digitalbridge-core' ), 'type' => 'email' ),
				array( 'id' => '_db_office_image', 'label' => __( 'Office Image', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_roadmap_item' => array(
				array( 'id' => '_db_roadmap_year', 'label' => __( 'Year Range', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_roadmap_image', 'label' => __( 'Roadmap Image', 'digitalbridge-core' ), 'type' => 'image' ),
			),
			'db_resource' => array(
				array( 'id' => '_db_resource_type', 'label' => __( 'Type (e.g. Whitepaper, e-Book)', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_resource_category', 'label' => __( 'Category', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_resource_filesize', 'label' => __( 'File Size', 'digitalbridge-core' ), 'type' => 'text' ),
				array( 'id' => '_db_resource_file', 'label' => __( 'Download File', 'digitalbridge-core' ), 'type' => 'file' ),
				array( 'id' => '_db_resource_cover', 'label' => __( 'Resource Cover', 'digitalbridge-core' ), 'type' => 'image' ),
			),
		);

		foreach ( $meta_fields as $post_type => $fields ) {
			$cpt_obj = get_post_type_object( $post_type );
			if ( $cpt_obj ) {
				add_meta_box(
					'dbcore_' . $post_type . '_meta',
					sprintf( __( '%s Details', 'digitalbridge-core' ), $cpt_obj->labels->singular_name ),
					array( __CLASS__, 'render_meta_box' ),
					$post_type,
					'normal',
					'high',
					array( 'fields' => $fields )
				);
			}
		}
	}

	public static function render_meta_box( $post, $metabox ) {
		$fields = $metabox['args']['fields'];
		wp_nonce_field( 'dbcore_meta_nonce', 'dbcore_meta_nonce' );
		?>
		<table class="form-table">
		<?php foreach ( $fields as $field ) : ?>
			<tr>
				<th><label for="<?php echo esc_attr( $field['id'] ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
				<td>
					<?php
					$value = get_post_meta( $post->ID, $field['id'], true );
					switch ( $field['type'] ) {
						case 'textarea':
							echo '<textarea name="' . esc_attr( $field['id'] ) . '" id="' . esc_attr( $field['id'] ) . '" class="large-text" rows="4">' . esc_textarea( $value ) . '</textarea>';
							break;
						case 'number':
							echo '<input type="number" name="' . esc_attr( $field['id'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
							break;
						case 'email':
							echo '<input type="email" name="' . esc_attr( $field['id'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
							break;
						case 'image':
							echo '<input type="text" name="' . esc_attr( $field['id'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $value ) . '" class="regular-text dbcore-image-url">';
							echo '<button type="button" class="button dbcore-upload-image" style="margin-top:0.5rem;">' . esc_html__( 'Upload Image', 'digitalbridge-core' ) . '</button>';
							if ( $value ) {
								echo '<div class="dbcore-image-preview" style="margin-top:0.5rem;"><img src="' . esc_url( $value ) . '" style="max-width:200px;height:auto;border-radius:8px;"></div>';
							} else {
								echo '<div class="dbcore-image-preview" style="margin-top:0.5rem;"></div>';
							}
							break;
						case 'file':
							echo '<input type="text" name="' . esc_attr( $field['id'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $value ) . '" class="regular-text dbcore-image-url">';
							echo '<button type="button" class="button dbcore-upload-image" style="margin-top:0.5rem;">' . esc_html__( 'Upload File', 'digitalbridge-core' ) . '</button>';
							break;
						default:
							echo '<input type="text" name="' . esc_attr( $field['id'] ) . '" id="' . esc_attr( $field['id'] ) . '" value="' . esc_attr( $value ) . '" class="regular-text">';
					}
					?>
				</td>
			</tr>
		<?php endforeach; ?>
		</table>
		<?php
	}

	public static function save_meta( $post_id ) {
		if ( ! isset( $_POST['dbcore_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dbcore_meta_nonce'] ) ), 'dbcore_meta_nonce' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$all_fields = array(
			'_db_book_category', '_db_book_vol', '_db_book_id', '_db_book_cover',
			'_db_stat_value', '_db_stat_suffix', '_db_stat_desc',
			'_db_testimonial_quote', '_db_testimonial_author', '_db_testimonial_role', '_db_testimonial_avatar',
			'_db_team_role', '_db_team_photo', '_db_team_bio',
			'_db_case_study_client', '_db_case_study_result', '_db_case_study_image',
			'_db_process_number', '_db_process_icon',
			'_db_feature_desc', '_db_feature_image',
			'_db_faq_answer',
			'_db_office_region', '_db_office_address', '_db_office_email', '_db_office_image',
			'_db_roadmap_year', '_db_roadmap_image',
			'_db_resource_type', '_db_resource_category', '_db_resource_filesize', '_db_resource_file', '_db_resource_cover',
		);

		foreach ( $all_fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				if ( '_db_faq_answer' === $field ) {
					update_post_meta( $post_id, $field, wp_kses_post( wp_unslash( $_POST[ $field ] ) ) );
				} elseif ( in_array( $field, array( '_db_testimonial_avatar', '_db_resource_file', '_db_resource_cover' ), true ) ) {
					update_post_meta( $post_id, $field, esc_url_raw( wp_unslash( $_POST[ $field ] ) ) );
				} else {
					update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
				}
			}
		}
	}
}
