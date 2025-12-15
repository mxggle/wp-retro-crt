# WP Retro CRT

A market-ready core plugin for adding retro terminal effects to your WordPress site.

## Features

- **WP Retro CRT Terminal Block**: A retro-styled terminal block with bloom, jitter, and scanline effects.
- **Retro Line Shortcode**: Easily add command line style text.
- **Retro Image Shortcode**: Display images with CRT phosphor and blending effects.

## Usage

1. Activate the plugin.
2. Go to **Settings > Retro CRT**.
3. Enable or Disable features using the checkboxes.
4. Save Changes.

### Shortcodes

- `[retro_crt]System initializing...[/retro_crt]` - Wraps content in a CRT container.
- `[crt_line user="admin" cmd="ls -la" out="index.php style.css"]` - Displays a terminal command line.
- `[retro_crt_image src="url_to_image" filter="on"]` - Displays an image with CRT effects.
