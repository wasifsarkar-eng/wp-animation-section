<?php
/**
 * Plugin Name: WP Animation Section
 * Plugin URI:  https://example.com/
 * Description: Renders a full-screen animated frame section via shortcode [home_animation].
 * Version:     1.0.0
 * Author:      Auto Generated
 * License:     GPLv2 or later
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function wp_animation_section_register_assets() {
    wp_register_style(
        'wp-animation-section-style',
        plugin_dir_url( __FILE__ ) . 'assets/css/wp-animation-section.css',
        array(),
        '1.0.0'
    );

    wp_register_script(
        'wp-animation-section-script',
        plugin_dir_url( __FILE__ ) . 'assets/js/wp-animation-section.js',
        array(),
        '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'wp_animation_section_register_assets' );

function wp_animation_section_render() {
    wp_enqueue_style( 'wp-animation-section-style' );
    wp_enqueue_script( 'wp-animation-section-script' );

    $frame_count = 230;
    $frames_base_url = 'https://devu1b.customdev.solutions/trulybetterhome/wp-content/uploads/frames/';
    $frame_prefix = 'Sheets_Laundry_Website_Scroll_1440p_';
    $section_id = 'wp-animation-section-' . uniqid();
    $copy_sections = array(
        array(
            'title' => 'No Plastic Jugs',
            'text'  => 'At least 14 million tons of plastic end up in the ocean every year, and plastic makes up 80% of all marine debris found from surface waters to deep-sea sediments.',
        ),
        array(
            'title' => 'A Real <br>Space Saver',
            'text'  => 'Our packaging is lightweight and space-saving so you can focus on the things that matter.',
        ),
        array(
            'title' => 'Clean Laundry,<br> Less Mess',
            'text'  => 'No pouring, no measuring, no drips - just toss in one lightweight powerful laundry detergent sheet in place of your regular detergent for the same cleaning power without the fuss.',
        ),
    );

    ob_start();
    ?>
    <section id="<?php echo esc_attr( $section_id ); ?>" class="wp-animation-section" data-frame-count="<?php echo esc_attr( $frame_count ); ?>">
        <div class="wp-animation-section__background"></div>
        <div class="wp-animation-section__frame-wrap">
            <div class="wp-animation-section__frames">
                <?php for ( $frame_index = 0; $frame_index < $frame_count; $frame_index++ ) :
                    $frame_number = $frame_index + 1;
                    $frame_src = $frames_base_url . $frame_prefix . $frame_number . '.webp';
                    ?>
                    <div class="wp-animation-frame-item<?php echo esc_attr( $frame_index === 0 ? ' is-visible' : '' ); ?>" data-frame-index="<?php echo esc_attr( $frame_index ); ?>">
                        <img
                            class="wp-animation-frame-image"
                            src="<?php echo esc_url( $frame_src ); ?>"
                            alt="Sheets Laundry Club animation frame <?php echo esc_attr( $frame_number ); ?>"
                            loading="<?php echo $frame_index === 0 ? 'eager' : 'lazy'; ?>"
                        />
                    </div>
                <?php endfor; ?>
            </div>
        </div>
        <div class="wp-animation-section__copy-root">
            <?php foreach ( $copy_sections as $index => $section ) : ?>
                <div class="wp-animation-section__copy-slide" data-copy-index="<?php echo esc_attr( $index ); ?>">
                    <h2><?php echo wp_kses_post( $section['title'] ); ?></h2>
                    <p><?php echo esc_html( $section['text'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

function wp_animation_section_shortcode( $atts ) {
    return wp_animation_section_render();
}
add_shortcode( 'home_animation', 'wp_animation_section_shortcode' );
