<?php
/**
 * Elementor Widget: AshishLink
 *
 * @package AshishLink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Class AshishLink_Widget
 */
class AshishLink_Widget extends Widget_Base {

	public function get_name() {
		return 'ashishlink';
	}

	public function get_title() {
		return __( 'AshishLink', 'ashishlink' );
	}

	public function get_icon() {
		return 'eicon-link';
	}

	public function get_categories() {
		return array( 'general' );
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'section_content',
			array(
				'label' => __( 'Button Settings', 'ashishlink' ),
			)
		);

		$this->add_control(
			'link_url',
			array(
				'label'         => __( 'Redirect URL', 'ashishlink' ),
				'type'          => Controls_Manager::URL,
				'placeholder'   => 'https://example.com',
				'show_external' => true,
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'   => __( 'Button Text', 'ashishlink' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Go', 'ashishlink' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<a href="<?php echo esc_url( $settings['link_url']['url'] ); ?>" class="ashishlink-button" target="<?php echo esc_attr( $settings['link_url']['is_external'] ? '_blank' : '_self' ); ?>">
			<?php echo esc_html( $settings['button_text'] ); ?>
		</a>
		<?php
	}
}