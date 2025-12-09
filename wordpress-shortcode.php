<?php
/**
 * Maat Mons Simulation WordPress Shortcode
 *
 * Add this code to your theme's functions.php file
 * or create a custom plugin
 *
 * Usage: [maat_mons] or [maat_mons height="600"]
 */

function maat_mons_simulation_shortcode($atts) {
    // Parse shortcode attributes
    $atts = shortcode_atts(
        array(
            'height' => '800',
            'width' => '100%',
            'file_url' => '/wp-content/uploads/maat-mons-simulation.html'
        ),
        $atts,
        'maat_mons'
    );

    // Sanitize inputs
    $height = esc_attr($atts['height']);
    $width = esc_attr($atts['width']);
    $file_url = esc_url($atts['file_url']);

    // Build the iframe HTML
    $html = '<div class="maat-mons-container" style="width: 100%; max-width: 100%; margin: 20px auto;">';
    $html .= '<iframe ';
    $html .= 'src="' . $file_url . '" ';
    $html .= 'width="' . $width . '" ';
    $html .= 'height="' . $height . 'px" ';
    $html .= 'frameborder="0" ';
    $html .= 'loading="lazy" ';
    $html .= 'style="border: none; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.3); display: block;">';
    $html .= '</iframe>';

    // Optional caption
    $html .= '<div style="text-align: center; margin-top: 15px; font-family: Arial, sans-serif;">';
    $html .= '<p style="color: #666; font-size: 14px; margin: 0;">';
    $html .= '<strong>Maat Mons - Venus Volcano Simulation</strong><br>';
    $html .= '<em>Interactive 3D visualization using NASA data</em>';
    $html .= '</p>';
    $html .= '</div>';

    $html .= '</div>';

    return $html;
}
add_shortcode('maat_mons', 'maat_mons_simulation_shortcode');

/**
 * Alternative: Gutenberg Block Registration
 * Uncomment to register as a custom Gutenberg block
 */
/*
function maat_mons_register_block() {
    if (!function_exists('register_block_type')) {
        return;
    }

    wp_register_script(
        'maat-mons-block',
        get_template_directory_uri() . '/blocks/maat-mons.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_template_directory() . '/blocks/maat-mons.js')
    );

    register_block_type('custom/maat-mons', array(
        'editor_script' => 'maat-mons-block',
    ));
}
add_action('init', 'maat_mons_register_block');
*/

/**
 * Usage Examples:
 *
 * Basic:
 * [maat_mons]
 *
 * Custom height:
 * [maat_mons height="600"]
 *
 * Custom URL:
 * [maat_mons file_url="https://yoursite.com/path/to/maat-mons-simulation.html"]
 *
 * All custom:
 * [maat_mons height="700" width="100%" file_url="/custom/path/simulation.html"]
 */
?>
