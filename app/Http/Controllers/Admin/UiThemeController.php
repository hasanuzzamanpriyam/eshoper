<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\Http\Controllers\Controller;
use App\Model\BusinessSetting;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class UiThemeController extends Controller
{
    /**
     * All available presets with their design tokens.
     *
     * @return array
     */
    public static function presets(): array
    {
        return [
            'classic' => [
                'name' => 'eShoper Classic',
                'primary_color' => '#045cff',
                'secondary_color' => '#6c757d',
                'accent_color' => '#045cff',
                'bg_color' => '#ffffff',
                'surface_color' => '#f8f9fa',
                'text_color' => '#212529',
                'header_bg' => '#ffffff',
                'header_text' => '#212529',
                'footer_bg' => '#f8f9fa',
                'footer_text' => '#212529',
                'border_radius' => '8px',
                'font_family' => 'Inter',
                'dark_mode' => false,
            ],
            'eco-green' => [
                'name' => 'Eco Green',
                'primary_color' => '#15803d',
                'secondary_color' => '#65a30d',
                'accent_color' => '#15803d',
                'bg_color' => '#f7fdf9',
                'surface_color' => '#ecfdf5',
                'text_color' => '#14532d',
                'header_bg' => '#ffffff',
                'header_text' => '#14532d',
                'footer_bg' => '#ecfdf5',
                'footer_text' => '#14532d',
                'border_radius' => '12px',
                'font_family' => 'Poppins',
                'dark_mode' => false,
            ],
            'royal-navy-gold' => [
                'name' => 'Royal Navy & Gold',
                'primary_color' => '#1e3a8a',
                'secondary_color' => '#d97706',
                'accent_color' => '#d97706',
                'bg_color' => '#ffffff',
                'surface_color' => '#eff6ff',
                'text_color' => '#1e293b',
                'header_bg' => '#1e3a8a',
                'header_text' => '#ffffff',
                'footer_bg' => '#1e3a8a',
                'footer_text' => '#ffffff',
                'border_radius' => '6px',
                'font_family' => 'Plus Jakarta Sans',
                'dark_mode' => false,
            ],
            'warm-terracotta' => [
                'name' => 'Warm Terracotta',
                'primary_color' => '#c2410c',
                'secondary_color' => '#e87942',
                'accent_color' => '#c2410c',
                'bg_color' => '#fffaf5',
                'surface_color' => '#fed7aa',
                'text_color' => '#7c2d12',
                'header_bg' => '#c2410c',
                'header_text' => '#ffffff',
                'footer_bg' => '#c2410c',
                'footer_text' => '#ffffff',
                'border_radius' => '10px',
                'font_family' => 'Hind Siliguri',
                'dark_mode' => false,
            ],
            'minimal-monochrome' => [
                'name' => 'Minimal Monochrome',
                'primary_color' => '#111827',
                'secondary_color' => '#6b7280',
                'accent_color' => '#111827',
                'bg_color' => '#ffffff',
                'surface_color' => '#f3f4f6',
                'text_color' => '#111827',
                'header_bg' => '#111827',
                'header_text' => '#ffffff',
                'footer_bg' => '#111827',
                'footer_text' => '#ffffff',
                'border_radius' => '4px',
                'font_family' => 'Roboto',
                'dark_mode' => false,
            ],
            'modern-dark' => [
                'name' => 'Modern Dark',
                'primary_color' => '#06b6d4',
                'secondary_color' => '#22d3ee',
                'accent_color' => '#06b6d4',
                'bg_color' => '#0f172a',
                'surface_color' => '#1e293b',
                'text_color' => '#f8fafc',
                'header_bg' => '#0f172a',
                'header_text' => '#f8fafc',
                'footer_bg' => '#0f172a',
                'footer_text' => '#f8fafc',
                'border_radius' => '8px',
                'font_family' => 'Inter',
                'dark_mode' => true,
            ],
        ];
    }

    /**
     * Get the active theme settings with safe defaults.
     * Results are cached; cleared on every update/reset.
     *
     * @return array
     */
    public static function getActiveTheme(): array
    {
        return Cache::rememberForever('ui_theme_settings', function () {
            $row = BusinessSetting::where('type', 'ui_theme_settings')->first();

            if (! $row || ! $row->value) {
                return self::presets()['classic'] + ['preset_key' => 'classic', 'apply_to_admin' => false];
            }

            $stored = json_decode($row->value, true);

            if (! is_array($stored)) {
                return self::presets()['classic'] + ['preset_key' => 'classic', 'apply_to_admin' => false];
            }

            // Merge with defaults so any new fields are always present
            $defaults = self::presets()['classic'];
            $defaults['preset_key'] = 'classic';
            $defaults['apply_to_admin'] = false;

            return array_merge($defaults, $stored);
        });
    }

    /**
     * Clear the cached theme settings.
     */
    public static function clearCache(): void
    {
        Cache::forget('ui_theme_settings');
    }

    /**
     * Display the UI Themes customizer page.
     */
    public function index()
    {
        $theme = self::getActiveTheme();
        $presets = self::presets();

        return view('admin-views.business-settings.ui-themes', compact('theme', 'presets'));
    }

    /**
     * Save custom theme values or selected preset.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'preset_key' => 'sometimes|string|in:custom,classic,eco-green,royal-navy-gold,warm-terracotta,minimal-monochrome,modern-dark',
            'primary_color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'secondary_color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'accent_color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'bg_color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'surface_color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'text_color' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'header_bg' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'header_text' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'footer_bg' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'footer_text' => 'sometimes|regex:/^#[0-9a-fA-F]{6}$/',
            'border_radius' => 'sometimes|regex:/^\d+(px|rem|em)$/',
            'font_family' => 'sometimes|in:Inter,Poppins,Roboto,Plus Jakarta Sans,Hind Siliguri',
            'apply_to_admin' => 'sometimes|boolean',
            'dark_mode' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            $error = Helpers::error_processor($validator);
            return response()->json(['status' => 'error', 'message' => $error[0]['message'] ?? 'Validation failed'], 422);
        }

        $input = $request->only([
            'preset_key', 'primary_color', 'secondary_color', 'accent_color',
            'bg_color', 'surface_color', 'text_color', 'header_bg', 'header_text',
            'footer_bg', 'footer_text', 'border_radius', 'font_family',
            'apply_to_admin', 'dark_mode',
        ]);

        // Remove nulls
        $input = array_filter($input, fn($v) => $v !== null);

        // If a preset is selected (not custom), merge preset values as base then override with input
        if (! empty($input['preset_key']) && $input['preset_key'] !== 'custom') {
            $presets = self::presets();
            if (isset($presets[$input['preset_key']])) {
                $base = $presets[$input['preset_key']];
                unset($base['name']);
                $input = array_merge($base, $input);
            }
        }

        self::saveTheme($input);

        Toastr::success(translate('ui_theme_updated_successfully'));
        return response()->json(['status' => 'success', 'message' => translate('ui_theme_updated_successfully')]);
    }

    /**
     * Apply a preset one-click.
     */
    public function applyPreset(Request $request, $key)
    {
        $presets = self::presets();

        if (! isset($presets[$key])) {
            return response()->json(['status' => 'error', 'message' => translate('invalid_preset')], 404);
        }

        $preset = $presets[$key];
        $name = $preset['name'];
        unset($preset['name']);
        $preset['preset_key'] = $key;

        self::saveTheme($preset);

        Toastr::success(translate('ui_theme_applied', ['preset' => $name]));
        return response()->json(['status' => 'success', 'message' => translate('ui_theme_applied', ['preset' => $name])]);
    }

    /**
     * Reset to default theme.
     */
    public function reset()
    {
        $default = self::presets()['classic'];
        $name = $default['name'];
        unset($default['name']);
        $default['preset_key'] = 'classic';
        $default['apply_to_admin'] = false;

        self::saveTheme($default);

        Toastr::success(translate('ui_theme_reset_successfully'));
        return response()->json(['status' => 'success', 'message' => translate('ui_theme_reset_successfully')]);
    }

    /**
     * Persist theme settings to business_settings and clear cache.
     */
    private static function saveTheme(array $data): void
    {
        $row = BusinessSetting::where('type', 'ui_theme_settings')->first();

        if ($row) {
            $row->value = json_encode($data);
            $row->save();
        } else {
            BusinessSetting::create([
                'type' => 'ui_theme_settings',
                'value' => json_encode($data),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        self::clearCache();
    }
}
