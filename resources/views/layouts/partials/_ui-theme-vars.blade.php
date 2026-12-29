@php
use App\Http\Controllers\Admin\UiThemeController;
$theme = UiThemeController::getActiveTheme();
$applyToAdmin = isset($theme['apply_to_admin']) && $theme['apply_to_admin'] === true;
$darkMode = isset($theme['dark_mode']) && $theme['dark_mode'] === true;
$fontFamily = isset($theme['font_family']) ? $theme['font_family'] : 'Inter';
@endphp

<style id="eshoper-ui-theme">
    :root {
        --theme-primary: {{ $theme['primary_color'] ?? '#045cff' }};
        --theme-secondary: {{ $theme['secondary_color'] ?? '#6c757d' }};
        --theme-accent: {{ $theme['accent_color'] ?? '#045cff' }};
        --theme-bg: {{ $theme['bg_color'] ?? '#ffffff' }};
        --theme-surface: {{ $theme['surface_color'] ?? '#f8f9fa' }};
        --theme-text: {{ $theme['text_color'] ?? '#212529' }};
        --theme-header-bg: {{ $theme['header_bg'] ?? '#ffffff' }};
        --theme-header-text: {{ $theme['header_text'] ?? '#212529' }};
        --theme-footer-bg: {{ $theme['footer_bg'] ?? '#f8f9fa' }};
        --theme-footer-text: {{ $theme['footer_text'] ?? '#212529' }};
        --theme-radius: {{ $theme['border_radius'] ?? '8px' }};
        --theme-font: '{{ $fontFamily }}', sans-serif;
    }

    /* Load Google Font if not system default */
    @if ($fontFamily !== 'Inter')
        @if ($fontFamily === 'Poppins')
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        @elseif ($fontFamily === 'Roboto')
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap');
        @elseif ($fontFamily === 'Plus Jakarta Sans')
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
        @elseif ($fontFamily === 'Hind Siliguri')
        @import url('https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap');
        @endif
    @endif

    /* Body overrides */
    body {
        background-color: var(--theme-bg) !important;
        color: var(--theme-text) !important;
        font-family: var(--theme-font) !important;
    }

    /* Navbar / Header overrides */
    .navbar,
    .navbar-light,
    .navbar-stuck-menu,
    .header-bg {
        background-color: var(--theme-header-bg) !important;
    }

    .navbar a,
    .navbar .nav-link,
    .navbar-brand,
    .navbar-light .navbar-nav .nav-link {
        color: var(--theme-header-text) !important;
    }

    /* Button overrides */
    .btn-primary,
    .btn--primary {
        background-color: var(--theme-primary) !important;
        border-color: var(--theme-primary) !important;
    }

    .btn-secondary {
        background-color: var(--theme-secondary) !important;
        border-color: var(--theme-secondary) !important;
    }

    /* Card overrides */
    .card {
        border-color: var(--theme-primary) !important;
        border-radius: var(--theme-radius) !important;
    }

    /* Text color overrides */
    .text-primary,
    .text-base,
    .active-menu {
        color: var(--theme-primary) !important;
    }

    /* Badge overrides */
    .badge {
        border-radius: var(--theme-radius) !important;
    }

    /* Dark mode */
    @if ($darkMode)
    body[data-theme="dark"],
    body.dark-mode {
        background-color: var(--theme-bg) !important;
        color: var(--theme-text) !important;
    }
    @endif

    /* Admin-specific overrides (only when apply_to_admin is true) */
    @if ($applyToAdmin)
    .sidebar,
    .navbar-vertical-aside,
    #sidebarMain aside {
        background-color: var(--theme-header-bg) !important;
    }

    .navbar-vertical-aside-menu-link,
    #sidebarMain .nav-link {
        color: var(--theme-header-text) !important;
    }

    .btn-primary,
    .btn--primary {
        background-color: var(--theme-primary) !important;
        border-color: var(--theme-primary) !important;
    }
    @endif
</style>