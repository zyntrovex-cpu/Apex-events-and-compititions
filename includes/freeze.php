<?php
/**
 * Minimal-site "freeze" mode.
 *
 * When `site_mode = minimal`, only the pages listed in
 * allowed_minimal_pages() are served to the public. Every other public
 * page files are left on disk so they can be re-enabled later by
 * simply setting `site_mode = full` in the admin Site Settings.
 *
 * To restore the full site: UPDATE site_settings
 *                           SET setting_value='full'
 *                           WHERE setting_key='site_mode';
 */

if (!function_exists('site_mode')) {
    function site_mode(): string {
        $m = setting('site_mode', 'minimal');
        return $m === 'full' ? 'full' : 'minimal';
    }
}

if (!function_exists('allowed_minimal_pages')) {
    function allowed_minimal_pages(): array {
        // The six user-facing pages in the header menu, plus the
        // registration form the "Register Now" button opens. Every
        // other page file is left on disk so it can be re-enabled
        // later by adding it back to this list or flipping site_mode
        // to 'full'.
        return [
            'index.php',
            'competitions.php',
            'upcoming-events.php',
            'about.php',
            'downloads.php',
            'contact.php',
            // Supporting pages kept live so the Register / Post buttons work.
            'register-tt-league.php',
            'make-your-post.php',
        ];
    }
}

if (!function_exists('freeze_if_minimal')) {
    /**
     * Call this at the very top of any page that should disappear when
     * site_mode is 'minimal'.
     */
    function freeze_if_minimal(): void {
        if (site_mode() !== 'minimal') return;
        $current = basename($_SERVER['PHP_SELF'] ?? '');
        if (!in_array($current, allowed_minimal_pages(), true)) {
            header('Location: index.php', true, 302);
            exit;
        }
    }
}

if (!function_exists('is_minimal_mode')) {
    function is_minimal_mode(): bool { return site_mode() === 'minimal'; }
}
