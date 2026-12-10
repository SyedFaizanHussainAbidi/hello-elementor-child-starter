<?php
/**
 * Elementor "Info Box" widget: heading, text and an optional link, with an
 * optional "Read more" toggle handled by assets/js/elementor-init.js.
 *
 * Loaded only from inc/create-module.php, inside Elementor's widget hook.
 *
 * @package HelloElementorChild
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

/**
 * Info Box widget.
 */
class Hello_Child_Info_Box_Widget extends Widget_Base {

	/**
	 * Widget slug. Also used by the JS handler: frontend/element_ready/hec-info-box.default.
	 */
	public function get_name(): string {
		return 'hec-info-box';
	}

	/**
	 * Name shown in the Elementor panel.
	 */
	public function get_title(): string {
		return esc_html__( 'Info Box', 'hello-elementor-child' );
	}

	/**
	 * Panel icon.
	 */
	public function get_icon(): string {
		return 'eicon-info-box';
	}

	/**
	 * Panel category, registered in inc/create-module.php.
	 *
	 * @return string[]
	 */
	public function get_categories(): array {
		return array( 'hec-widgets' );
	}

	/**
	 * Search keywords in the panel.
	 *
	 * @return string[]
	 */
	public function get_keywords(): array {
		return array( 'info', 'box', 'card', 'read more' );
	}

	/**
	 * Register the widget controls (the fields in the Elementor panel).
	 */
	protected function register_controls(): void {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'hello-elementor-child' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'hello-elementor-child' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Why choose us', 'hello-elementor-child' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'hello-elementor-child' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Add a short description here.', 'hello-elementor-child' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'collapsible',
			array(
				'label'        => esc_html__( 'Collapse text behind "Read more"', 'hello-elementor-child' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'link_text',
			array(
				'label'   => esc_html__( 'Link text', 'hello-elementor-child' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link', 'hello-elementor-child' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the widget on the front end and in the editor preview.
	 *
	 * All values come from editors, but they are still escaped here, so a
	 * lower-privileged user (for example an Author with Elementor access)
	 * cannot inject markup or scripts.
	 */
	protected function render(): void {
		$settings    = $this->get_settings_for_display();
		$title       = isset( $settings['title'] ) ? (string) $settings['title'] : '';
		$text        = isset( $settings['text'] ) ? (string) $settings['text'] : '';
		$link_text   = isset( $settings['link_text'] ) ? (string) $settings['link_text'] : '';
		$collapsible = isset( $settings['collapsible'] ) && 'yes' === $settings['collapsible'];
		$has_link    = '' !== $link_text && ! empty( $settings['link']['url'] );
		$text_id     = 'hec-info-box-text-' . $this->get_id();

		echo '<div class="hec-info-box' . ( $collapsible ? ' hec-info-box--collapsible' : '' ) . '">';

		if ( '' !== $title ) {
			echo '<h3 class="hec-info-box__title">' . esc_html( $title ) . '</h3>';
		}

		if ( '' !== $text ) {
			echo '<div class="hec-info-box__text" id="' . esc_attr( $text_id ) . '">' . wp_kses_post( wpautop( $text ) ) . '</div>';
		}

		if ( $collapsible && '' !== $text ) {
			// The JS handler hides the text and wires this button up. Without JS the text stays visible.
			echo '<button type="button" class="hec-info-box__toggle" aria-expanded="true" aria-controls="' . esc_attr( $text_id ) . '" hidden>';
			echo esc_html__( 'Read more', 'hello-elementor-child' );
			echo '</button>';
		}

		if ( $has_link ) {
			$this->add_link_attributes( 'link', $settings['link'] );
			$this->add_render_attribute( 'link', 'class', 'hec-info-box__link' );
			echo '<a ';
			$this->print_render_attribute_string( 'link' );
			echo '>' . esc_html( $link_text ) . '</a>';
		}

		echo '</div>';
	}
}
