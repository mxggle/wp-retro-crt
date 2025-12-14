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
        $user = ! empty( $a['user'] ) ? $a['user'] : '~';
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
    $css = '
        /* Ultra CRT CSS */
        .ultra-crt-container {
            /* Theme Constants */
            --crt-bg-color: #0c0c0c;
            --crt-text-color: #e0f0e0; /* Brighter Atmosphere */
            --crt-glow-color: #33ff00;
            --crt-purple-text: #f0e0ff;
            --crt-purple-glow: #bd00ff;
            --crt-border-color: #222;
            --crt-scanline-color: rgba(0, 0, 0, 0.3);
            
            /* Background: Atmosphere */
            background: 
                radial-gradient(circle at center, rgba(40, 80, 40, 0.5) 0%, rgba(12, 12, 12, 0.9) 60%, #050505 100%);
            background-color: var(--crt-bg-color);

            color: var(--crt-text-color);
            padding: 30px;
            
            border-radius: 20px; 
            position: relative;
            overflow: hidden;
            font-family: "Courier New", Courier, monospace;
            
            border: 6px solid #1a1a1a;
            border-bottom-color: #2a2a2a;
            border-right-color: #2a2a2a; 
            
            box-shadow: 
                0 0 60px rgba(51, 255, 0, 0.2), /* Stronger outer glow */
                inset 0 0 80px rgba(0, 0, 0, 0.9);
                
            min-height: 300px;
            
            /* Instability: Global Opacity Flicker */
            animation: globalFlicker 3s infinite;
        }

        /* Glass Reflection */
        .ultra-crt-container::after {
            content: " ";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg, 
                rgba(255,255,255,0.05) 0%, 
                rgba(255,255,255,0.01) 20%, 
                rgba(255,255,255,0) 50%
            );
            pointer-events: none;
            z-index: 30;
            border-radius: 14px;
        }

        .crt-screen {
            position: relative;
            z-index: 10;
            padding: 20px;
            height: 100%;
            overflow: hidden;
            /* Screen Jitter (Vertical Sync issue) + Rapid Flicker */
            animation: 
                screenJitter 50ms infinite,
                rapidFlicker 0.1s infinite;
            pointer-events: none;
        }

        /* Scanlines Animation: High speed interlacing effect */
        .crt-screen::before {
            display: block;
            position: absolute;
            z-index: 1;
            /* Requested fast scanline cycle */
            animation: scanlines .1s linear infinite;
            inset: 0;
            /* Pattern for scanlines */
            background-image: repeating-linear-gradient(
                to bottom, 
                rgba(0, 0, 0, 0.15), 
                rgba(0, 0, 0, 0.15) 2px, 
                rgba(0, 0, 0, 0) 2px, 
                rgba(0, 0, 0, 0) 4px
            );
            background-size: 100% 4px;
            pointer-events: none;
            content: ""
        }

        .crt-content {
            pointer-events: auto;
            position: relative;
            z-index: 2;
            text-shadow:
                0 0 2px #e0ffe0,
                0 0 6px var(--crt-glow-color),
                0 0 14px var(--crt-glow-color);
            line-height: 1.6;
            font-size: 1.1em;
            font-weight: bold;
            /* Text intensity pulse */
            animation: textPulse 2s ease-in-out infinite;
        }

        /* Static Lines Overlay (Stripes) */
        .ultra-crt-container::before {
            content: " ";
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0) 50%,
                    var(--crt-scanline-color) 50%);
            background-size: 100% 4px;
            z-index: 20;
            pointer-events: none;
        }

        /* Moving Searchlight */
        .scanline {
            width: 100%;
            height: 15vh;
            background: linear-gradient(0deg,
                    rgba(0, 0, 0, 0) 0%,
                    rgba(51, 255, 0, 0.08) 50%,
                    rgba(0, 0, 0, 0) 100%);
            position: absolute;
            z-index: 22;
            top: 0;
            left: 0;
            animation: scanlineRoll 6s linear infinite;
            pointer-events: none;
            opacity: 0.5;
            mix-blend-mode: overlay;
        }

        /* Animations */
        
        @keyframes scanlines {
            0% { background-position: 0 0; }
            100% { background-position: 0 4px; } /* Must match background-size of pattern */
        }

        @keyframes scanlineRoll {
            0% { top: -20%; }
            100% { top: 120%; }
        }

        @keyframes screenJitter {
            0% { transform: translateY(0); }
            50% { transform: translateY(0.5px); }
            100% { transform: translateY(-0.5px); }
        }

        /* Unstable power flicker (Rapid) */
        @keyframes rapidFlicker {
            0% { opacity: 0.98; }
            50% { opacity: 0.95; }
            100% { opacity: 0.98; }
        }

        /* Slow, deep instability */
        @keyframes globalFlicker {
            0% { opacity: 1; }
            5% { opacity: 0.9; }
            10% { opacity: 1; }
            15% { opacity: 1; }
            20% { opacity: 0.95; }
            50% { opacity: 1; }
            80% { opacity: 0.98; }
            95% { opacity: 0.9; }
            100% { opacity: 1; }
        }
        
        /* Text breathing */
        @keyframes textPulse {
             0%, 100% { opacity: 1; text-shadow: 0 0 2px #e0ffe0, 0 0 6px var(--crt-glow-color), 0 0 14px var(--crt-glow-color); }
             50% { opacity: 0.9; text-shadow: 0 0 2px #e0ffe0, 0 0 8px var(--crt-glow-color), 0 0 18px var(--crt-glow-color); }
        }

        .prompt-user {
            color: var(--crt-purple-text);
            text-shadow:
                0 0 2px #f0e0ff,
                0 0 6px var(--crt-purple-glow),
                0 0 12px var(--crt-purple-glow);
        }
    ';
    
    wp_add_inline_style( 'wp-block-library', $css );
}
