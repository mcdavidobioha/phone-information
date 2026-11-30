# Phone Specs WordPress Plugin

A legacy WordPress plugin that embeds phone hardware specifications in a page or post. Its `[psid]` shortcode looks up a model and displays details such as the display, chipset, memory, storage, camera, and battery.

![Shortcode, model lookup, and rendered phone specification card](docs/overview.svg)

## Try it locally

1. Copy this repository into a disposable site's `wp-content/plugins/php-phone-specs-wordpress-plugin/` directory and activate **Phone Specification Database**.
2. Add a Shortcode block and enter `[psid brand="BRAND_NAME" slug="MODEL_SLUG"]`, replacing both placeholders with values accepted by the lookup.
3. Preview the page. The lookup needs outbound network access, and upstream changes may prevent old models from loading.

See [`phone-information.php`](phone-information.php) for shortcode registration and [`includes/classes/`](includes/classes/) for the lookup and rendering helpers.

**Status:** Historical WordPress experiment. Current WordPress/PHP compatibility is unverified. The plugin does not grant reuse rights for third-party specifications or images.
