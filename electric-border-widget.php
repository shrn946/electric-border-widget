<?php
/**
 * Plugin Name: Electric Border Card for Elementor
 * Description: Dramatic electric border widget with animated SVG displacement and button support.
 * Version: 1.1.2
 * Author: Your Name
 * Text Domain: electric-border-widget
 * Requires at least: Elementor 3.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'elementor/init', 'electric_border_register_widget' );

function electric_border_register_widget() {
    if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
        return;
    }

    class Electric_Border_Widget extends \Elementor\Widget_Base {

        public function get_name() { return 'electric_border'; }
        public function get_title() { return esc_html__( 'Electric Border Card', 'electric-border-widget' ); }
        public function get_icon() { return 'eicon-border'; }
        public function get_categories() { return [ 'basic' ]; }

        protected function register_controls() {
            // === CONTENT ===
            $this->start_controls_section( 'content_section', [
                'label' => esc_html__( 'Content', 'electric-border-widget' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]);

            $this->add_control( 'eb_title', [
                'label' => esc_html__( 'Title', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Electric Border',
            ]);
            $this->add_control( 'eb_badge', [
                'label' => esc_html__( 'Badge Text', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Dramatic',
            ]);
            $this->add_control( 'eb_description', [
                'label' => esc_html__( 'Description', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => "In case you'd like to emphasize something very dramatically.",
            ]);

            // Button Controls
            $this->add_control( 'eb_show_button', [
                'label' => esc_html__( 'Show Button', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'label_on' => esc_html__( 'Show', 'electric-border-widget' ),
                'label_off' => esc_html__( 'Hide', 'electric-border-widget' ),
                'return_value' => 'yes',
            ]);

            $this->add_control( 'eb_button_text', [
                'label' => esc_html__( 'Button Text', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Learn More',
            ]);

            $this->add_control( 'eb_button_link', [
                'label' => esc_html__( 'Button Link', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'electric-border-widget' ),
                'default' => [ 'url' => '#', 'is_external' => '', 'nofollow' => '' ],
            ]);

            $this->end_controls_section();

            // === STYLE ===
            $this->start_controls_section( 'style_section', [
                'label' => esc_html__( 'Style', 'electric-border-widget' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]);

            $this->add_control( 'eb_border_color', [
                'label' => esc_html__( 'Border Color', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#dd8448',
            ]);
            $this->add_control( 'eb_bg_color', [
                'label' => esc_html__( 'Card Background', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#252525',
            ]);
            $this->add_responsive_control( 'eb_width', [
                'label' => esc_html__( 'Width', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 200, 'max' => 800 ] ],
                'default' => [ 'unit' => 'px', 'size' => 350 ],
            ]);
            $this->add_responsive_control( 'eb_height', [
                'label' => esc_html__( 'Height', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 300, 'max' => 1000 ] ],
                'default' => [ 'unit' => 'px', 'size' => 500 ],
            ]);
            $this->add_control( 'eb_radius', [
                'label' => esc_html__( 'Border Radius', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'default' => [ 'size' => 24, 'unit' => 'px' ],
            ]);
            $this->add_control( 'eb_anim_speed', [
                'label' => esc_html__( 'Animation Duration (seconds)', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [ '' => [ 'min' => 2, 'max' => 12, 'step' => 0.5 ] ],
                'default' => [ 'size' => 6 ],
            ]);
            $this->add_control( 'eb_enable_filter', [
                'label' => esc_html__( 'Enable Electric Distortion', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]);

            $this->end_controls_section();

            // === BUTTON STYLE ===
            $this->start_controls_section( 'button_style_section', [
                'label' => esc_html__( 'Button Style', 'electric-border-widget' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]);

            $this->add_control( 'eb_btn_bg', [
                'label' => esc_html__( 'Button Background', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#dd8448',
            ]);
            $this->add_control( 'eb_btn_text_color', [
                'label' => esc_html__( 'Button Text Color', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]);
            $this->add_control( 'eb_btn_bg_hover', [
                'label' => esc_html__( 'Button Background (Hover)', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f0a060',
            ]);
            $this->add_control( 'eb_btn_text_color_hover', [
                'label' => esc_html__( 'Button Text Color (Hover)', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]);
            $this->add_control( 'eb_btn_radius', [
                'label' => esc_html__( 'Button Border Radius', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'default' => [ 'size' => 14, 'unit' => 'px' ],
            ]);
            
            // Fixed: Use separate controls for padding instead of Dimensions (more reliable)
            $this->add_control( 'eb_btn_padding_vertical', [
                'label' => esc_html__( 'Button Padding (Vertical)', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
                'default' => [ 'size' => 12, 'unit' => 'px' ],
            ]);
            $this->add_control( 'eb_btn_padding_horizontal', [
                'label' => esc_html__( 'Button Padding (Horizontal)', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 60 ] ],
                'default' => [ 'size' => 24, 'unit' => 'px' ],
            ]);
            
            $this->add_control( 'eb_btn_margin_top', [
                'label' => esc_html__( 'Button Top Margin', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'default' => [ 'size' => 16, 'unit' => 'px' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 50 ] ],
            ]);

            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'eb_btn_typography',
                'label' => esc_html__( 'Button Typography', 'electric-border-widget' ),
                'selector' => '{{WRAPPER}} .eb-button',
            ]);

            $this->end_controls_section();

            // === TYPOGRAPHY ===
            $this->start_controls_section( 'typography_section', [
                'label' => esc_html__( 'Typography', 'electric-border-widget' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]);

            $this->add_control( 'eb_title_color', [
                'label' => esc_html__( 'Title Color', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]);
            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'eb_title_typography',
                'selector' => '{{WRAPPER}} .eb-title',
            ]);

            $this->add_control( 'eb_desc_color', [
                'label' => esc_html__( 'Description Color', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(255,255,255,0.5)',
            ]);
            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'eb_desc_typography',
                'selector' => '{{WRAPPER}} .eb-description',
            ]);

            $this->add_control( 'eb_badge_color', [
                'label' => esc_html__( 'Badge Text Color', 'electric-border-widget' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => 'rgba(255,255,255,0.8)',
            ]);
            $this->add_group_control( \Elementor\Group_Control_Typography::get_type(), [
                'name' => 'eb_badge_typography',
                'selector' => '{{WRAPPER}} .eb-scrollbar-glass',
            ]);

            $this->end_controls_section();
        }

        protected function render() {
            $settings = $this->get_settings_for_display();
            $uid = $this->get_id();
            $anim_dur = esc_attr( $settings['eb_anim_speed']['size'] ) . 's';
            $filter_url = ( 'yes' === $settings['eb_enable_filter'] ) ? "url(#eb-turbulent-{$uid})" : 'none';

            // Build button HTML safely
            $button_html = '';
            if ( 'yes' === $settings['eb_show_button'] && ! empty( trim( $settings['eb_button_text'] ) ) ) {
                $link = $settings['eb_button_link'];
                $url = ! empty( $link['url'] ) ? esc_url( $link['url'] ) : '#';
                $target = ! empty( $link['is_external'] ) ? ' target="_blank"' : '';
                $rel = ! empty( $link['nofollow'] ) ? ' rel="nofollow"' : '';
                
                $button_html = sprintf(
                    '<a class="eb-button" href="%s"%s%s>%s</a>',
                    $url,
                    $target,
                    $rel,
                    esc_html( $settings['eb_button_text'] )
                );
            }

            // Build padding value safely
            $pad_v = $settings['eb_btn_padding_vertical']['size'] . $settings['eb_btn_padding_vertical']['unit'];
            $pad_h = $settings['eb_btn_padding_horizontal']['size'] . $settings['eb_btn_padding_horizontal']['unit'];
            $btn_radius = $settings['eb_btn_radius']['size'] . $settings['eb_btn_radius']['unit'];
            $btn_margin = $settings['eb_btn_margin_top']['size'] . $settings['eb_btn_margin_top']['unit'];

            $css_vars = sprintf(
                '--eb-color:%s;--eb-bg:%s;--eb-w:%s%s;--eb-h:%s%s;--eb-r:%s%s;--eb-anim-dur:%s;--eb-title-c:%s;--eb-desc-c:%s;--eb-badge-c:%s;--eb-btn-bg:%s;--eb-btn-text:%s;--eb-btn-bg-hover:%s;--eb-btn-text-hover:%s;--eb-btn-radius:%s;--eb-btn-pad-v:%s;--eb-btn-pad-h:%s;--eb-btn-margin-top:%s;',
                esc_attr( $settings['eb_border_color'] ),
                esc_attr( $settings['eb_bg_color'] ),
                esc_attr( $settings['eb_width']['size'] ),
                esc_attr( $settings['eb_width']['unit'] ),
                esc_attr( $settings['eb_height']['size'] ),
                esc_attr( $settings['eb_height']['unit'] ),
                esc_attr( $settings['eb_radius']['size'] ),
                esc_attr( $settings['eb_radius']['unit'] ),
                $anim_dur,
                esc_attr( $settings['eb_title_color'] ),
                esc_attr( $settings['eb_desc_color'] ),
                esc_attr( $settings['eb_badge_color'] ),
                esc_attr( $settings['eb_btn_bg'] ),
                esc_attr( $settings['eb_btn_text_color'] ),
                esc_attr( $settings['eb_btn_bg_hover'] ),
                esc_attr( $settings['eb_btn_text_color_hover'] ),
                $btn_radius,
                $pad_v,
                $pad_h,
                $btn_margin
            );
            ?>
            <style>
            .eb-wrapper-<?php echo esc_attr($uid); ?> {
                <?php echo $css_vars; ?>
                --eb-light: oklch(from var(--eb-color) l c h);
                --eb-gradient: oklch(from var(--eb-color) 0.3 calc(c / 2) h / 0.4);
                --eb-neutral: var(--eb-bg);
                position: relative;
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
                padding: 40px 0;
                font-family: system-ui, -apple-system, sans-serif;
                box-sizing: border-box;
            }
            .eb-wrapper-<?php echo esc_attr($uid); ?> * { box-sizing: border-box; }
            
            .eb-card-container {
                padding: 2px;
                border-radius: var(--eb-r);
                position: relative;
                background: linear-gradient(-30deg, var(--eb-gradient), transparent, var(--eb-gradient)),
                            linear-gradient(to bottom, var(--eb-neutral), var(--eb-neutral));
            }
            .eb-inner-container { position: relative; }
            .eb-border-outer {
                border: 2px solid rgba(221, 132, 72, 0.5);
                border-radius: var(--eb-r);
                padding-right: 4px;
                padding-bottom: 4px;
            }
            .eb-main-card {
                width: var(--eb-w);
                height: var(--eb-h);
                border-radius: var(--eb-r);
                border: 2px solid var(--eb-color);
                margin-top: -4px;
                margin-left: -4px;
                filter: <?php echo $filter_url; ?>;
                background: var(--eb-neutral);
                overflow: hidden;
            }
            .eb-glow-layer-1, .eb-glow-layer-2, .eb-overlay-1, .eb-overlay-2, .eb-background-glow, .eb-content-container {
                position: absolute; top: 0; left: 0; width: 100%; height: 100%; border-radius: var(--eb-r); pointer-events: none;
            }
            .eb-glow-layer-1 { border: 2px solid rgba(221, 132, 72, 0.6); filter: blur(1px); }
            .eb-glow-layer-2 { border: 2px solid var(--eb-light); filter: blur(4px); }
            .eb-overlay-1 { opacity: 1; mix-blend-mode: overlay; transform: scale(1.1); filter: blur(16px); background: linear-gradient(-30deg, white, transparent 30%, transparent 70%, white); }
            .eb-overlay-2 { opacity: 0.5; mix-blend-mode: overlay; transform: scale(1.1); filter: blur(16px); background: linear-gradient(-30deg, white, transparent 30%, transparent 70%, white); }
            .eb-background-glow { filter: blur(32px); transform: scale(1.1); opacity: 0.3; z-index: -1; background: linear-gradient(-30deg, var(--eb-light), transparent, var(--eb-color)); }
            
            .eb-content-container { pointer-events: auto; display: flex; flex-direction: column; }
            .eb-content-top { display: flex; flex-direction: column; padding: 48px; padding-bottom: 16px; flex: 1; }
            .eb-content-bottom { display: flex; flex-direction: column; padding: 48px; padding-top: 16px; align-items: flex-start; }
            
            .eb-scrollbar-glass {
                background: radial-gradient(47.2% 50% at 50.39% 88.37%, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0) 100%), rgba(255,255,255,0.04);
                position: relative; transition: background 0.3s ease; border-radius: 14px;
                width: fit-content; padding: 8px 16px; text-transform: uppercase; font-weight: bold; font-size: 14px;
                color: var(--eb-badge-c);
            }
            .eb-scrollbar-glass:hover { background: radial-gradient(47.2% 50% at 50.39% 88.37%, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0) 100%), rgba(255,255,255,0.08); }
            .eb-scrollbar-glass::before {
                content: ""; position: absolute; inset: 0; padding: 1px;
                background: linear-gradient(150deg, rgba(255,255,255,0.48) 16.73%, rgba(255,255,255,0.08) 30.2%, rgba(255,255,255,0.08) 68.2%, rgba(255,255,255,0.6) 81.89%);
                border-radius: inherit; mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                mask-composite: xor; -webkit-mask-composite: xor; pointer-events: none;
            }
            
            .eb-title { font-size: 36px; font-weight: 500; margin-top: auto; color: var(--eb-title-c); }
            .eb-description { opacity: 0.5; color: var(--eb-desc-c); line-height: 1.5; margin: 0; }
            .eb-divider { margin: 16px 0; border: none; height: 1px; background-color: currentColor; opacity: 0.1; mask-image: linear-gradient(to right, transparent, black, transparent); -webkit-mask-image: linear-gradient(to right, transparent, black, transparent); }
            
            /* Button Styles - FIXED PADDING */
            .eb-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: var(--eb-btn-bg);
                color: var(--eb-btn-text);
                padding: var(--eb-btn-pad-v) var(--eb-btn-pad-h);
                border-radius: var(--eb-btn-radius);
                text-decoration: none;
                font-weight: 500;
                transition: all 0.3s ease;
                border: 2px solid transparent;
                margin-top: var(--eb-btn-margin-top);
                cursor: pointer;
                white-space: nowrap;
                line-height: 1;
            }
            .eb-button:hover {
                background: var(--eb-btn-bg-hover);
                color: var(--eb-btn-text-hover);
                transform: translateY(-2px);
                box-shadow: 0 8px 24px rgba(221, 132, 72, 0.3);
            }
            .eb-button:active { transform: translateY(0); }
            </style>

            <div class="eb-wrapper-<?php echo esc_attr($uid); ?>">
                <!-- Animated SVG Filter -->
                <svg class="eb-svg" style="position:absolute;width:0;height:0;pointer-events:none" aria-hidden="true">
                    <defs>
                        <filter id="eb-turbulent-<?php echo esc_attr($uid); ?>" colorInterpolationFilters="sRGB" x="-20%" y="-20%" width="140%" height="140%">
                            <feTurbulence type="turbulence" baseFrequency="0.02" numOctaves="10" result="noise1" seed="1" />
                            <feOffset in="noise1" dx="0" dy="0" result="offsetNoise1">
                                <animate attributeName="dy" values="700; 0" dur="<?php echo $anim_dur; ?>" repeatCount="indefinite" calcMode="linear" />
                            </feOffset>
                            <feTurbulence type="turbulence" baseFrequency="0.02" numOctaves="10" result="noise2" seed="1" />
                            <feOffset in="noise2" dx="0" dy="0" result="offsetNoise2">
                                <animate attributeName="dy" values="0; -700" dur="<?php echo $anim_dur; ?>" repeatCount="indefinite" calcMode="linear" />
                            </feOffset>
                            <feTurbulence type="turbulence" baseFrequency="0.02" numOctaves="10" result="noise3" seed="2" />
                            <feOffset in="noise3" dx="0" dy="0" result="offsetNoise3">
                                <animate attributeName="dx" values="490; 0" dur="<?php echo $anim_dur; ?>" repeatCount="indefinite" calcMode="linear" />
                            </feOffset>
                            <feTurbulence type="turbulence" baseFrequency="0.02" numOctaves="10" result="noise4" seed="2" />
                            <feOffset in="noise4" dx="0" dy="0" result="offsetNoise4">
                                <animate attributeName="dx" values="0; -490" dur="<?php echo $anim_dur; ?>" repeatCount="indefinite" calcMode="linear" />
                            </feOffset>
                            <feComposite in="offsetNoise1" in2="offsetNoise2" result="part1" />
                            <feComposite in="offsetNoise3" in2="offsetNoise4" result="part2" />
                            <feBlend in="part1" in2="part2" mode="color-dodge" result="combinedNoise" />
                            <feDisplacementMap in="SourceGraphic" in2="combinedNoise" scale="30" xChannelSelector="R" yChannelSelector="B" />
                        </filter>
                    </defs>
                </svg>

                <div class="eb-card-container">
                    <div class="eb-inner-container">
                        <div class="eb-border-outer">
                            <div class="eb-main-card"></div>
                        </div>
                        <div class="eb-glow-layer-1"></div>
                        <div class="eb-glow-layer-2"></div>
                    </div>
                    <div class="eb-overlay-1"></div>
                    <div class="eb-overlay-2"></div>
                    <div class="eb-background-glow"></div>

                    <div class="eb-content-container">
                        <div class="eb-content-top">
                            <div class="eb-scrollbar-glass"><?php echo esc_html( $settings['eb_badge'] ); ?></div>
                            <p class="eb-title"><?php echo esc_html( $settings['eb_title'] ); ?></p>
                        </div>
                        <hr class="eb-divider">
                        <div class="eb-content-bottom">
                            <p class="eb-description"><?php echo wp_kses_post( $settings['eb_description'] ); ?></p>
                            <?php echo $button_html; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    }

    \Elementor\Plugin::instance()->widgets_manager->register( new Electric_Border_Widget() );
}