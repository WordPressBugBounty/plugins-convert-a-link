<?php

if (!defined('ABSPATH')) {
    exit;
}

class CAL_AIV_Path_Filter {
    /**
     * Paths that are never reported: WordPress system routes and machine formats, not content pages.
     * This is the only list. Each entry is a regex fragment, matched against the lower-cased,
     * URL-decoded path without its query string. Don't use "#" in a pattern.
     */
    const EXCLUDED_PATTERNS = array(
        // WordPress core routes. Matched as a segment anywhere: WordPress can live in a subdirectory
        // or behind /index.php/.
        '(^|/)wp-json(/|$)',
        '(^|/)(wp-admin|wp-includes)(/|$)',
        '(^|/)(wp-login|wp-cron|wp-comments-post|xmlrpc|wp-config|wp-signup|wp-activate|wp-trackback|wp-links-opml|wp-mail|phpinfo)\.php(/|$)',
        // Static files under wp-content only: some sites serve pages from there.
        '(^|/)wp-content/.*\.(css|mjs|js|map|png|jpe?g|gif|webp|avif|svg|ico|bmp|woff2?|ttf|otf|eot|mp4|webm|mp3)$',
        // Feeds and sitemaps
        '(^|/)(feed|rss|atom)(/|$)',
        '(^|/)[^/]*sitemap[^/]*\.(xml|xsl)(\.gz)?$',
        '(^|/)(rsslatest|opensearch)\.xml$',
        // Embeds, trackbacks and comment pages
        '/embed/?$',
        '(^|/)trackback/?$',
        '/comment-page-\d+/?$',
        // Well-known files
        '(^|/)(robots|ads|app-ads|llms)\.txt$',
        '(^|/)favicon\.ico$',
        '^/cdn-cgi/',
        // Dot-segments: /.well-known/ and scanner probes such as /.env or /.git/config.
        '(^|/)\.[^/]',
        // Shop, account, search and API routes
        '(^|/)(cart|checkout|my-account|login|search|graphql|api)(/|$)',
        '(^|/)(config|meta|products)\.json$',
        '(^|/)(filemanager|news)\.php(/|$)',
        // Not /index.php/some-post/: that is a content page on index.php permalinks.
        '(^|/)index\.php$',
        // Malformed paths
        '[,>]|\]\]',
    );

    public static function is_excluded($path) {
        $path = strtolower(rawurldecode((string) $path));
        if ($path === '' || $path[0] !== '/') {
            $path = '/' . $path;
        }

        return preg_match('#' . implode('|', self::EXCLUDED_PATTERNS) . '#', $path) === 1;
    }
}
