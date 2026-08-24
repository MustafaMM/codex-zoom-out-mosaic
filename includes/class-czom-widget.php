<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Codex_Zoom_Out_Mosaic_Widget extends Widget_Base {

	public function get_name() {
		return 'czom-zoom-out-mosaic';
	}

	public function get_title() {
		return esc_html__( 'Zoom-Out Color Mosaic', 'codex-zoom-out-mosaic' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'gallery', 'mosaic', 'zoom', 'scroll', 'grid', 'grayscale', 'color' );
	}

	public function get_script_depends() {
		return array( 'czom-widget' );
	}

	public function get_style_depends() {
		return array( 'czom-widget' );
	}

	protected function register_controls() {
		$this->register_content_controls();
		$this->register_grid_controls();
		$this->register_motion_controls();
		$this->register_color_controls();
		$this->register_style_controls();
	}

	private function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Images & Headline', 'codex-zoom-out-mosaic' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Mosaic image', 'codex-zoom-out-mosaic' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'codex-zoom-out-mosaic' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'alt',
			array(
				'label'       => esc_html__( 'Alternative text', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'position',
			array(
				'label'   => esc_html__( 'Focal position', 'codex-zoom-out-mosaic' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '50% 50%',
				'options' => array(
					'50% 50%'   => esc_html__( 'Center', 'codex-zoom-out-mosaic' ),
					'50% 0%'    => esc_html__( 'Top', 'codex-zoom-out-mosaic' ),
					'50% 100%'  => esc_html__( 'Bottom', 'codex-zoom-out-mosaic' ),
					'0% 50%'    => esc_html__( 'Left', 'codex-zoom-out-mosaic' ),
					'100% 50%'  => esc_html__( 'Right', 'codex-zoom-out-mosaic' ),
					'25% 25%'   => esc_html__( 'Top left', 'codex-zoom-out-mosaic' ),
					'75% 25%'   => esc_html__( 'Top right', 'codex-zoom-out-mosaic' ),
					'25% 75%'   => esc_html__( 'Bottom left', 'codex-zoom-out-mosaic' ),
					'75% 75%'   => esc_html__( 'Bottom right', 'codex-zoom-out-mosaic' ),
				),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Source images', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->demo_defaults(),
				'title_field' => '{{{ label }}}',
				'description' => esc_html__( 'Add, remove, and reorder freely. The list repeats to fill one continuous grid; the middle four rendered tiles become the opening view.', 'codex-zoom-out-mosaic' ),
			)
		);

		$this->add_control(
			'headline',
			array(
				'label'       => esc_html__( 'Headline', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'What is creativity?', 'codex-zoom-out-mosaic' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Section accessibility label', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'A grayscale mosaic zooms out and becomes colorful', 'codex-zoom-out-mosaic' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	private function register_grid_controls() {
		$this->start_controls_section(
			'grid_section',
			array(
				'label' => esc_html__( 'Mosaic Layout', 'codex-zoom-out-mosaic' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'tile_count',
			array(
				'label'       => esc_html__( 'Rendered tile count', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 20,
				'max'         => 180,
				'step'        => 1,
				'default'     => 60,
				'description' => esc_html__( 'Sixty tiles with ten columns creates the reference-style 10 × 6 grid.', 'codex-zoom-out-mosaic' ),
			)
		);

		$this->add_control(
			'columns',
			array(
				'label'     => esc_html__( 'Columns', 'codex-zoom-out-mosaic' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 6,
				'max'       => 20,
				'step'      => 1,
				'default'   => 10,
				'selectors' => array( '{{WRAPPER}} .czom-widget' => '--czom-cols: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'codex-zoom-out-mosaic' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 32, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array( '{{WRAPPER}} .czom-widget' => '--czom-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Tile corner radius', 'codex-zoom-out-mosaic' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'selectors'  => array( '{{WRAPPER}} .czom-widget' => '--czom-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'final_overscan',
			array(
				'label'       => esc_html__( 'Final grid bleed', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 1.3,
				'step'        => 0.01,
				'default'     => 1,
				'description' => esc_html__( 'A value of 1 fits the complete 10 × 6 grid to the viewport. Increase slightly only when you want deliberate edge bleed.', 'codex-zoom-out-mosaic' ),
			)
		);

		$this->add_control(
			'full_bleed',
			array(
				'label'        => esc_html__( 'Full browser width', 'codex-zoom-out-mosaic' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'codex-zoom-out-mosaic' ),
				'label_off'    => esc_html__( 'No', 'codex-zoom-out-mosaic' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	private function register_motion_controls() {
		$this->start_controls_section(
			'motion_section',
			array(
				'label' => esc_html__( 'Motion', 'codex-zoom-out-mosaic' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_distance',
			array(
				'label'      => esc_html__( 'Scroll distance', 'codex-zoom-out-mosaic' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 200, 'max' => 700, 'step' => 25 ) ),
				'default'    => array( 'unit' => '%', 'size' => 300 ),
			)
		);

		$this->add_control(
			'headline_start',
			array(
				'label'       => esc_html__( 'Headline entrance point', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.35,
				'max'         => 0.9,
				'step'        => 0.05,
				'default'     => 0.55,
				'description' => esc_html__( 'A value of 0.55 begins the headline slightly past halfway.', 'codex-zoom-out-mosaic' ),
			)
		);

		$this->add_control(
			'scrub_smoothing',
			array(
				'label'       => esc_html__( 'Scrub smoothing', 'codex-zoom-out-mosaic' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 2,
				'step'        => 0.1,
				'default'     => 0.4,
				'description' => esc_html__( 'A short catch-up softens wheel and touchpad steps. Zero uses the balanced 0.4-second default.', 'codex-zoom-out-mosaic' ),
			)
		);

		$this->add_control(
			'mobile_behavior',
			array(
				'label'   => esc_html__( 'Phones', 'codex-zoom-out-mosaic' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'static',
				'options' => array(
					'static'  => esc_html__( 'Static colorful composition', 'codex-zoom-out-mosaic' ),
					'animate' => esc_html__( 'Run full animation', 'codex-zoom-out-mosaic' ),
				),
			)
		);

		$this->end_controls_section();
	}

	private function register_color_controls() {
		$this->start_controls_section(
			'color_section',
			array(
				'label' => esc_html__( 'Image Treatment', 'codex-zoom-out-mosaic' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$controls = array(
			'start_grayscale' => array( 'Opening grayscale', 100, 0, 100 ),
			'start_contrast'  => array( 'Opening contrast', 85, 40, 160 ),
			'start_brightness'=> array( 'Opening brightness', 60, 30, 130 ),
			'end_grayscale'   => array( 'Final grayscale', 0, 0, 100 ),
			'end_contrast'    => array( 'Final contrast', 100, 40, 160 ),
			'end_brightness'  => array( 'Final brightness', 82, 30, 130 ),
			'overlay_start'   => array( 'Opening overlay opacity', 8, 0, 80 ),
			'overlay_end'     => array( 'Final overlay opacity', 18, 0, 80 ),
		);

		foreach ( $controls as $name => $config ) {
			$this->add_control(
				$name,
				array(
					'label'      => esc_html__( $config[0], 'codex-zoom-out-mosaic' ),
					'type'       => Controls_Manager::SLIDER,
					'size_units' => array( '%' ),
					'range'      => array( '%' => array( 'min' => $config[2], 'max' => $config[3], 'step' => 1 ) ),
					'default'    => array( 'unit' => '%', 'size' => $config[1] ),
				)
			);
		}

		$this->end_controls_section();
	}

	private function register_style_controls() {
		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Appearance', 'codex-zoom-out-mosaic' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background', 'codex-zoom-out-mosaic' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#151619',
				'selectors' => array( '{{WRAPPER}} .czom-widget' => '--czom-background: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Overlay color', 'codex-zoom-out-mosaic' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => array( '{{WRAPPER}} .czom-widget' => '--czom-overlay-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'headline_color',
			array(
				'label'     => esc_html__( 'Headline color', 'codex-zoom-out-mosaic' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .czom-headline' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'headline_typography',
				'selector' => '{{WRAPPER}} .czom-headline',
			)
		);

		$this->add_responsive_control(
			'headline_max_width',
			array(
				'label'      => esc_html__( 'Headline max width', 'codex-zoom-out-mosaic' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 260, 'max' => 1400, 'step' => 10 ),
					'vw' => array( 'min' => 30, 'max' => 95, 'step' => 1 ),
				),
				'default'    => array( 'unit' => 'vw', 'size' => 80 ),
				'selectors'  => array( '{{WRAPPER}} .czom-headline' => 'max-inline-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'headline_alignment',
			array(
				'label'   => esc_html__( 'Headline alignment', 'codex-zoom-out-mosaic' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array( 'title' => esc_html__( 'Left', 'codex-zoom-out-mosaic' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'codex-zoom-out-mosaic' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => esc_html__( 'Right', 'codex-zoom-out-mosaic' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'toggle'    => false,
				'selectors' => array( '{{WRAPPER}} .czom-headline' => 'text-align: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	private function demo_defaults() {
		$defaults = array();

		for ( $index = 1; $index <= 16; $index++ ) {
			$number     = str_pad( (string) $index, 2, '0', STR_PAD_LEFT );
			$defaults[] = array(
				'label'    => sprintf( esc_html__( 'Artwork %s', 'codex-zoom-out-mosaic' ), $number ),
				'image'    => array( 'url' => CZOM_URL . 'assets/demo/' . $number . '.svg' ),
				'alt'      => '',
				'position' => '50% 50%',
			);
		}

		return $defaults;
	}

	private function setting_number( $settings, $key, $fallback ) {
		if ( isset( $settings[ $key ]['size'] ) && is_numeric( $settings[ $key ]['size'] ) ) {
			return (float) $settings[ $key ]['size'];
		}

		if ( isset( $settings[ $key ] ) && is_numeric( $settings[ $key ] ) ) {
			return (float) $settings[ $key ];
		}

		return (float) $fallback;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = array();

		foreach ( (array) ( $settings['items'] ?? array() ) as $item ) {
			$url = isset( $item['image']['url'] ) ? esc_url_raw( $item['image']['url'] ) : '';
			if ( '' === $url ) {
				continue;
			}

			$items[] = array(
				'url'      => $url,
				'alt'      => isset( $item['alt'] ) ? sanitize_text_field( $item['alt'] ) : '',
				'position' => isset( $item['position'] ) ? sanitize_text_field( $item['position'] ) : '50% 50%',
			);
		}

		if ( empty( $items ) ) {
			$items[] = array(
				'url'      => CZOM_URL . 'assets/demo/01.svg',
				'alt'      => '',
				'position' => '50% 50%',
			);
		}

		$tile_count = max( 20, min( 180, isset( $settings['tile_count'] ) ? (int) $settings['tile_count'] : 60 ) );
		$columns    = max( 6, min( 20, isset( $settings['columns'] ) ? (int) $settings['columns'] : 10 ) );
		$overscan   = max( 1, min( 1.3, isset( $settings['final_overscan'] ) ? (float) $settings['final_overscan'] : 1 ) );
		$distance   = max( 200, min( 700, $this->setting_number( $settings, 'scroll_distance', 300 ) ) );
		$headline   = isset( $settings['headline'] ) ? $settings['headline'] : '';
		$aria       = isset( $settings['aria_label'] ) ? $settings['aria_label'] : '';

		$scrub_smoothing = isset( $settings['scrub_smoothing'] ) ? (float) $settings['scrub_smoothing'] : 0.4;
		if ( $scrub_smoothing <= 0 ) {
			$scrub_smoothing = 0.4;
		}

		$motion_settings = array(
			'finalOverscan'  => $overscan,
			'scrollDistance' => $distance,
			'headlineStart'  => max( 0.35, min( 0.9, isset( $settings['headline_start'] ) ? (float) $settings['headline_start'] : 0.55 ) ),
			'scrub'          => max( 0.1, min( 2, $scrub_smoothing ) ),
			'mobileBehavior' => ( isset( $settings['mobile_behavior'] ) && 'animate' === $settings['mobile_behavior'] ) ? 'animate' : 'static',
			'startGrayscale' => max( 0, min( 100, $this->setting_number( $settings, 'start_grayscale', 100 ) ) ),
			'startContrast'  => max( 40, min( 160, $this->setting_number( $settings, 'start_contrast', 85 ) ) ),
			'startBrightness'=> max( 30, min( 130, $this->setting_number( $settings, 'start_brightness', 60 ) ) ),
			'endGrayscale'   => max( 0, min( 100, $this->setting_number( $settings, 'end_grayscale', 0 ) ) ),
			'endContrast'    => max( 40, min( 160, $this->setting_number( $settings, 'end_contrast', 100 ) ) ),
			'endBrightness'  => max( 30, min( 130, $this->setting_number( $settings, 'end_brightness', 82 ) ) ),
			'overlayStart'   => max( 0, min( 80, $this->setting_number( $settings, 'overlay_start', 8 ) ) ),
			'overlayEnd'     => max( 0, min( 80, $this->setting_number( $settings, 'overlay_end', 18 ) ) ),
		);

		$classes = array( 'czom-widget' );
		if ( ! isset( $settings['full_bleed'] ) || 'yes' === $settings['full_bleed'] ) {
			$classes[] = 'czom-widget--fullbleed';
		}
		if ( 'animate' === $motion_settings['mobileBehavior'] ) {
			$classes[] = 'czom-widget--mobile-animate';
		}
		$inline_style = sprintf(
			'--czom-cols:%d;--czom-start-gray:%s;--czom-start-contrast:%s;--czom-start-brightness:%s;--czom-section-vh:%s;',
			$columns,
			(string) ( $motion_settings['startGrayscale'] / 100 ),
			(string) ( $motion_settings['startContrast'] / 100 ),
			(string) ( $motion_settings['startBrightness'] / 100 ),
			(string) ( 100 + $distance )
		);
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( $inline_style ); ?>" data-czom-settings="<?php echo esc_attr( wp_json_encode( $motion_settings ) ); ?>">
			<section class="czom-stage" role="region" aria-label="<?php echo esc_attr( $aria ); ?>">
				<div class="czom-plane" aria-hidden="true">
					<?php for ( $index = 0; $index < $tile_count; $index++ ) : ?>
						<?php $item = $items[ $index % count( $items ) ]; ?>
						<figure class="czom-tile">
							<img class="czom-image" src="<?php echo esc_url( $item['url'] ); ?>" alt="<?php echo esc_attr( $index < count( $items ) ? $item['alt'] : '' ); ?>" style="object-position:<?php echo esc_attr( $item['position'] ); ?>" loading="eager" decoding="async">
						</figure>
					<?php endfor; ?>
				</div>
				<div class="czom-overlay" aria-hidden="true"></div>
				<?php if ( '' !== trim( $headline ) ) : ?>
					<h2 class="czom-headline"><?php echo esc_html( $headline ); ?></h2>
				<?php endif; ?>
			</section>
		</div>
		<?php
	}
}
