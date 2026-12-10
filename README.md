# Hello Elementor Child Starter

A modular, production-minded child theme for [Hello Elementor](https://wordpress.org/themes/hello-elementor/). It gives Elementor sites a clean place for custom CSS, jQuery, Elementor frontend scripts, a custom post type, a shortcode and a custom Elementor widget, without putting everything into one large `functions.php`.

## Overview

Most Hello Elementor child themes, including the official [hello-theme-child](https://github.com/elementor/hello-theme-child), are a `style.css` and a `functions.php` that enqueues one stylesheet. That is a good start, but on real client sites the child theme soon collects a post type, a few shortcodes, some jQuery and an Elementor widget, and `functions.php` grows into hundreds of lines.

This starter shows a structure that stays readable as the site grows:

- `functions.php` only defines constants, sets up the Classic Editor and loads modules.
- Each file in `inc/` does one job and can be removed by deleting one line.
- Styles and scripts are split by purpose and loaded in a predictable order.

## Problem it solves

- **Where do I put my code?** A clear folder for every kind of customization.
- **My Elementor JavaScript does not run.** Code that listens for `elementor/frontend/init` must be loaded *before* Elementor starts. This theme loads it at the right moment (see [How the Elementor script is loaded](#how-the-elementor-script-is-loaded)).
- **The site breaks when Elementor is deactivated.** The widget code only loads inside Elementor's own hook.
- **I only want the Classic Editor.** Two filters, no extra plugin, and a filter to turn it back off.

## Key features

| Feature | File |
|---|---|
| Modular bootstrap + Classic Editor setup | `functions.php` |
| Translations, `hec-card` image size, footer menu location, body class | `inc/theme-setup.php` |
| Correct CSS/JS loading with cache busting | `inc/enqueue.php` |
| Small hardening tweaks | `inc/security.php` |
| "Projects" post type + "Project Types" taxonomy | `inc/create-post.php` |
| `[hec_projects]` shortcode (responsive grid) | `inc/create-shortcode.php` |
| Custom Elementor widget ("Info Box") and widget category | `inc/create-module.php`, `inc/widgets/` |
| Custom styles | `assets/css/custom.css` |
| Media queries (Elementor's breakpoints) | `assets/css/responsive.css` |
| Site-wide jQuery (smooth scroll, sticky-header class) | `assets/js/custom.js` |
| Elementor frontend handlers (`elementor/frontend/init`) | `assets/js/elementor-init.js` |
| Smoke tests and CI on PHP 8.1 to 8.5 | `tests/`, `.github/workflows/ci.yml` |

## Technology stack

- WordPress 6.5+ (tested up to 7.1)
- PHP 8.1+ (`declare( strict_types=1 )` in every PHP file)
- Hello Elementor (parent theme) and Elementor (free). Elementor Pro is optional.
- jQuery (bundled with WordPress), plain CSS. No build step.
- Tooling: PHP_CodeSniffer with WordPress Coding Standards 3 and PHPCompatibilityWP, GitHub Actions.

## Folder structure

```
hello-elementor-child-starter/
├── .github/workflows/ci.yml     # PHP lint + smoke tests on PHP 8.1-8.5
├── assets/
│   ├── css/
│   │   ├── custom.css           # Your styles (loaded after the parent theme)
│   │   └── responsive.css       # Media queries (loaded after custom.css)
│   └── js/
│       ├── custom.js            # Site-wide jQuery
│       └── elementor-init.js    # Elementor frontend handlers
├── inc/                         # PHP modules, loaded by functions.php
│   ├── create-module.php        # Registers Elementor widgets + category
│   ├── create-post.php          # Project post type and taxonomy
│   ├── create-shortcode.php     # [hec_projects]
│   ├── enqueue.php              # All wp_enqueue_* calls
│   ├── security.php             # Hardening tweaks
│   ├── theme-setup.php          # Image sizes, menus, translations
│   └── widgets/
│       └── class-hello-child-info-box-widget.php
├── tests/smoke-test.php         # Runs without WordPress (stubbed functions)
├── functions.php                # Bootstrap + Classic Editor
├── phpcs.xml.dist               # Coding standards config
└── style.css                    # Theme header (Template: hello-elementor)
```

### Why `inc/` is at the top level, not inside `assets/`

`assets/` holds files the **browser** downloads: CSS, JavaScript and images. They are served by URL (`get_stylesheet_directory_uri()`).

`inc/` holds PHP that the **server** runs. It is loaded by file path (`get_stylesheet_directory()`) with `require_once`, and is never meant to be opened in a browser. Keeping the two apart:

- makes it clear which files are public and which are server code,
- lets you block direct web access to `inc/` on the server, or cache `assets/` aggressively, with one rule each,
- follows the layout used by the default WordPress themes and most professional themes (`inc/` for PHP, `assets/` for static files).

Each `inc/` file also starts with `if ( ! defined( 'ABSPATH' ) ) exit;`, so opening one directly by URL does nothing.

## Installation

1. Install and activate the **Hello Elementor** theme and the **Elementor** plugin.
2. Download this repository as a ZIP (**Code > Download ZIP**) and rename the folder inside to `hello-elementor-child-starter` if needed.
3. In WordPress go to **Appearance > Themes > Add New Theme > Upload Theme**, upload the ZIP and click **Activate**.
   Or copy the folder to `wp-content/themes/` and activate it there.
4. Visit **Settings > Permalinks** once if `/projects/` returns a 404 (the theme flushes rewrite rules on activation, so this is rarely needed).

## Configuration

**Keep the block editor instead of the Classic Editor.** Add this to a small plugin or a file in `wp-content/mu-plugins/`:

```php
add_filter( 'hello_child_enable_classic_editor', '__return_false' );
```

**Turn a module off.** Remove its line from the `$hello_child_modules` list in `functions.php`.

**Change breakpoints.** `responsive.css` uses Elementor's defaults (tablet up to 1024px, mobile up to 767px). If you change them in **Elementor > Site Settings > Layout > Breakpoints**, update the media queries too.

**Rename the prefix.** PHP functions use `hello_child_`, CSS classes and script handles use `hec-`. Search and replace both if you fork this theme for a client.

## Usage examples

### Shortcode

Use it in an Elementor **Shortcode** widget, the Classic Editor or a template:

```
[hec_projects]
[hec_projects count="6" columns="3"]
[hec_projects type="web-design" count="4" columns="2"]
```

| Attribute | Values | Default |
|---|---|---|
| `count` | 1 to 24 | 3 |
| `type` | A Project Type slug | all |
| `columns` | 1 to 4 (desktop; 2 on tablet, 1 on mobile) | 3 |

### Elementor widget

Open any page in Elementor, search for **Info Box** (category **Child Theme**), and fill in the title, text and optional link. Turn on **Collapse text behind "Read more"** to show a toggle button. Without JavaScript the text simply stays visible.

### Adding your own Elementor handler

In `assets/js/elementor-init.js`, inside the `elementor/frontend/init` callback:

```js
elementorFrontend.hooks.addAction( 'frontend/element_ready/image.default', function ( $scope ) {
	$scope.addClass( 'my-image-ready' );
} );
```

The handler runs on page load and again whenever that widget is re-rendered in the editor preview.

### How the Elementor script is loaded

Elementor triggers `elementor/frontend/init` once, while its frontend script starts up. A listener added after that point never runs, which is the most common reason custom Elementor JavaScript "does nothing".

`inc/enqueue.php` enqueues `elementor-init.js` on `elementor/frontend/before_enqueue_scripts`. That hook only fires on pages where Elementor loads its frontend, and it fires before Elementor enqueues its own scripts. The file depends on jQuery only and is not deferred, so WordPress prints it before Elementor's frontend script and the listener is ready in time.

`custom.js` is different: it does not depend on Elementor, so it loads on every page with `defer`.

## Screenshots

This is a starter theme, so the front end looks like Hello Elementor until you design it in Elementor. A `screenshot.png` for the Themes screen is not included yet (see Future improvements).

## Security considerations

Checks performed before publishing:

- **Escaping:** every dynamic value is escaped at output with `esc_html()`, `esc_attr()`, `esc_url()` or `wp_kses_post()`. This includes the Elementor widget, because users who can edit with Elementor are not always administrators.
- **Sanitizing and validation:** shortcode attributes are cast to integers and clamped (`count` 1 to 24, `columns` 1 to 4); `type` goes through `sanitize_title()`. The `author` query var is sanitized and must be numeric before it is acted on.
- **Capabilities:** the REST `/wp/v2/users` routes are hidden from users without `list_users`, to reduce username enumeration. The Projects post type uses the standard `post` capabilities.
- **Nonces:** the theme has no forms, AJAX or REST endpoints of its own, so there is nothing that needs a nonce. Add one if you add a form or AJAX action.
- **Direct access:** every PHP file exits when loaded outside WordPress.
- **Safe queries:** the shortcode uses `WP_Query` with published posts only, no raw SQL, and `no_found_rows` to skip the pagination count.
- **Tooling:** `php -l` on every file, WordPress Coding Standards 3 + PHPCompatibilityWP (PHP 8.1+) with 0 errors and 0 warnings, and 33 smoke tests covering escaping, sanitizing, capability checks and hook wiring.

Limitations:

- The smoke tests stub WordPress and Elementor functions. They are not a replacement for testing on a real WordPress + Elementor install.
- The hardening in `security.php` is basic. It does not replace updates, a security plugin, a firewall or server hardening.
- Post types registered in a theme disappear when the theme is switched. Move `inc/create-post.php` into a plugin if the content must survive a theme change.
- This project is not described as "completely secure"; review it for your own site.

## Compatibility

| Requirement | Version |
|---|---|
| WordPress | 6.5 or newer, tested up to 7.1 |
| PHP | 8.1 or newer (CI runs 8.1, 8.2, 8.3, 8.4, 8.5) |
| Parent theme | Hello Elementor |
| Elementor | Free version; uses the `elementor/widgets/register` and `elementor/frontend/before_enqueue_scripts` hooks |

## Running the checks locally

```bash
# Syntax
find . -name '*.php' -print0 | xargs -0 -n1 php -l

# Smoke tests (no WordPress needed)
php tests/smoke-test.php

# Coding standards (needs PHP_CodeSniffer with WPCS 3 and PHPCompatibilityWP installed)
phpcs --standard=phpcs.xml.dist .
```

## Future improvements

- Add a `screenshot.png` (1200x900) for the Themes screen.
- Add a `languages/hello-elementor-child.pot` translation template.
- Add an editor stylesheet so the Classic Editor matches the front end.
- Add Elementor Pro theme-builder examples for the Projects archive and single templates.
- Run the WordPress Coding Standards check in CI as well.

## License

GPL-2.0-or-later, the same license as WordPress and Hello Elementor. See [LICENSE](LICENSE).

## Author

**Syed Faizan Hussain Abidi**, WordPress developer. [GitHub](https://github.com/SyedFaizanHussainAbidi)
