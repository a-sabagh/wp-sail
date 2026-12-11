<?php

/**
 * 500 response.
 *
 * Self-contained on purpose: an error page has to render when the theme,
 * the stylesheet or the request that broke are all unavailable, so it carries
 * no asset of its own and loads nothing from outside.
 *
 * The throwable's message is shown only while WP_DEBUG is on. A 500 is raised
 * by the code failing rather than by anything the visitor asked for, so its
 * message tends to name internals and is not theirs to read.
 *
 * @var string $body Message from the throwable, already escaped by the kernel.
 */

$body  = $body ?? '';
$debug = defined('WP_DEBUG') && WP_DEBUG;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php esc_html_e('Something went wrong', 'wp-sail'); ?></title>
    <style>
        :root { color-scheme: light dark; }
        body {
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; margin: 0; padding: 2rem;
            background: #f6f7f9; color: #1d2327;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            line-height: 1.6;
        }
        .wpsail-error { max-width: 32rem; text-align: center; }
        .wpsail-error__code { margin: 0; font-size: 4rem; font-weight: 700; line-height: 1; opacity: 0.25; }
        .wpsail-error__title { margin: 0.75rem 0 0; font-size: 1.25rem; font-weight: 600; }
        .wpsail-error__body { margin: 0.5rem 0 0; opacity: 0.75; overflow-wrap: anywhere; }
        .wpsail-error__detail {
            margin: 1.25rem 0 0; padding: 0.75rem 1rem; text-align: start;
            border-radius: 6px; background: rgba(127, 127, 127, 0.12);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.8125rem; overflow-wrap: anywhere;
        }
        .wpsail-error__home { display: inline-block; margin-top: 1.5rem; color: #2271b1; }
        @media (prefers-color-scheme: dark) {
            body { background: #1d2327; color: #f0f0f1; }
            .wpsail-error__home { color: #72aee6; }
        }
    </style>
</head>
<body>
    <main class="wpsail-error">
        <p class="wpsail-error__code">500</p>
        <h1 class="wpsail-error__title"><?php esc_html_e('Something went wrong', 'wp-sail'); ?></h1>
        <p class="wpsail-error__body">
            <?php esc_html_e('The server could not complete your request. Please try again.', 'wp-sail'); ?>
        </p>
        <?php if ($debug && '' !== $body) : ?>
            <p class="wpsail-error__detail"><?php echo $body; ?></p>
        <?php endif; ?>
        <a class="wpsail-error__home" href="<?php echo esc_url(home_url('/')); ?>">
            <?php esc_html_e('Go to homepage', 'wp-sail'); ?>
        </a>
    </main>
</body>
</html>
