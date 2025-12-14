<?php
/**
 * Feature: Ultra CRT Terminal
 * 
 * Logic to register the Block and enqueue specific assets.
 */



add_action( 'init', 'harry_core_register_crt_block' );
add_shortcode( 'ultra_crt', 'harry_core_render_crt_shortcode' );
add_shortcode( 'line', 'harry_core_render_line_shortcode' );

function harry_core_render_crt_shortcode( $atts, $content = null ) {
    // Normalize attributes if needed, but for now we just use content
    // Important: Process nested shortcodes using do_shortcode
    $processed_content = do_shortcode( $content );
    $attributes = array( 'terminal_content' => $processed_content ? $processed_content : 'System initializing...' );
    // Enqueue styles if shortcode is used (though usually done via wp_enqueue_scripts action globally if enabled)
    // reliance on global enqueue in harry_core_crt_assets is fine as it's loaded when feature is enabled.
    return harry_core_render_crt_block( $attributes );
}

function harry_core_render_line_shortcode( $atts ) {
    $a = shortcode_atts( array(
        'cmd' => '',
        'out' => '',
        'user' => '',
    ), $atts );

    $output = '<div class="terminal-line">';
    
    // Prompt line
    if ( ! empty( $a['user'] ) || ! empty( $a['cmd'] ) ) {
        $user = ! empty( $a['user'] ) ? $a['user'] : 'visitor@harry-site';
        $path = '~'; // Default path
        $output .= '<span class="prompt-user">[' . esc_html( $user ) . ' ' . esc_html( $path ) . ']$</span> ';
        $output .= '<span class="prompt-cmd">' . esc_html( $a['cmd'] ) . '</span>';
        $output .= '<br/>';
    }

    // Output line
    if ( ! empty( $a['out'] ) ) {
        $output .= '<span class="prompt-out">' . esc_html( $a['out'] ) . '</span>';
        $output .= '<br/>';
    }

    $output .= '</div>';

    return $output;
}

function harry_core_register_crt_block() {
    // Basic Block Registration using register_block_type_from_metadata is preferred if we had block.json,
    // but here we will register a dynamic block style or just enqueue assets if we assume the block is already placed via a builder,
    // OR we register a simple block that wraps content.
    
    // For specific "Lazy Blocks" integration as requested, usually Lazy Blocks are PHP-defined or UI-defined.
    // If we want to define it programmatically without the UI plugin:
    // https://lazyblocks.com/documentation/blocks-code/
    
    if ( function_exists( 'lazyblocks' ) ) {
        lazyblocks()->add_block( array(
            'slug'      => 'ultra-crt',
            'title'     => 'Ultra CRT Terminal',
            'icon'      => '<svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V6h16v12zM6 10h2v2H6zm0 4h8v2H6z"/></svg>',
            'category'  => 'common',
            'controls'  => array(
                array(
                    'type'  => 'textarea',
                    'name'  => 'terminal_content',
                    'label' => 'Terminal Content',
                    'default' => 'System initializing...',
                ),
            ),
            'render_callback' => 'harry_core_render_crt_block',
        ) );
    }
}

function harry_core_render_crt_block( $attributes ) {
    $content = isset( $attributes['terminal_content'] ) ? $attributes['terminal_content'] : '';
    
    // Output the CRT HTML structure
    $output = '<div class="ultra-crt-container">';
    $output .= '  <div class="crt-screen">';
    // For shortcodes, we passed pre-processed content. 
    // If it's just text from the block attribute, we want to allow HTML if it came from the shortcode path?
    // The issue is distinguishing between raw text input and HTML content.
    // For now, we removed esc_html to allow inner HTML (like the lines we generated).
    // Security Note: Ensure terminal_content is trusted if allowing HTML.
    $output .= '    <div class="crt-content">' . nl2br( $content ) . '</div>';
    $output .= '    <div class="scanline"></div>';
    $output .= '  </div>';
    $output .= '</div>';
    
    return $output;
}

// Enqueue styles strictly for the frontend
add_action( 'wp_enqueue_scripts', 'harry_core_crt_assets' );

function harry_core_crt_assets() {
    $css = "
        /* Ultra CRT CSS */
        .ultra-crt-container {
            background-color: #050505; /* Deep black */
            padding: 20px;
            border-radius: 10px;
            position: relative; /* For scanline absolute positioning */
            overflow: hidden; /* Contain scanline */
            font-family: 'Courier New', Courier, monospace;
            color: #33ff00; /* Classic Terminal Green */
            border: 2px solid #333;
            box-shadow: 0 0 20px rgba(51, 255, 0, 0.2);
        }

        .crt-content {
            position: relative;
            z-index: 2;
            text-shadow: 0 0 5px #33ff00, 0 0 10px #33ff00; /* Bloom effect */
            animation: textJitter 0.5s infinite;
        }

        .scanline {
            width: 100%;
            height: 5px;
            background: rgba(51, 255, 0, 0.3);
            position: absolute;
            z-index: 3;
            top: 0;
            left: 0;
            opacity: 0.6;
            animation: scanlineRoll 3s linear infinite;
            pointer-events: none;
        }

        @keyframes scanlineRoll {
            0% { top: -5%; }
            100% { top: 105%; }
        }

        @keyframes textJitter {
            0% { transform: translate(0,0); opacity: 1; }
            5% { transform: translate(0.5px, 0); opacity: 0.98; }
            10% { transform: translate(-0.5px, 0); opacity: 1; }
            15% { transform: translate(0, 0.5px); opacity: 0.99; }
            20% { transform: translate(0, -0.5px); opacity: 1; }
            100% { transform: translate(0,0); opacity: 1; }
        }
    ";
    
    wp_add_inline_style( 'wp-block-library', $css );
}
