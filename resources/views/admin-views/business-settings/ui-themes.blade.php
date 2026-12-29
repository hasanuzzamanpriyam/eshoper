@extends('layouts.back-end.app')

@section('title', translate('ui_themes'))

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <h4 class="title-color">{{ translate('ui_themes') }}</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">{{ translate('ui_theme_description') }}</p>

                        <!-- Preset Cards Grid -->
                        <h6 class="mb-3">{{ translate('choose_a_preset') }}</h6>
                        <div class="row mb-4" id="preset-grid">
                            @foreach ($presets as $key => $preset)
                            <div class="col-md-4 col-lg-2 mb-3">
                                <div class="preset-card border rounded p-3 {{ $theme['preset_key'] === $key ? 'theme-active border-2 border-primary' : '' }}"
                                     onclick="applyPreset('{{ $key }}')"
                                     style="cursor: pointer; transition: all 0.2s;"
                                     onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'"
                                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow=''">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small class="text-muted">{{ $preset['name'] }}</small>
                                        @if ($theme['preset_key'] === $key)
                                        <span class="badge badge-success">{{ translate('active') }}</span>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-2 mb-2">
                                        <span class="color-swatch" style="background: {{ $preset['primary_color'] }}; width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 1px #ddd;"></span>
                                        <span class="color-swatch" style="background: {{ $preset['secondary_color'] }}; width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 1px #ddd;"></span>
                                        <span class="color-swatch" style="background: {{ $preset['accent_color'] }}; width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 1px #ddd;"></span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                        <small class="text-muted">{{ $theme['dark_mode'] === ($preset['dark_mode'] ?? false) ? '' : '' }}</small>
                                        <button class="btn btn-sm btn-primary px-3" onclick="event.stopPropagation(); applyPreset('{{ $key }}')">
                                            {{ translate('apply') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Custom Theme Editor -->
                        <div class="row mt-5">
                            <!-- Editor Controls -->
                            <div class="col-lg-8">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">{{ translate('custom_theme_editor') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="ui-theme-form">
                                            <div class="row">
                                                <!-- Colors -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('primary_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="primary_color" name="primary_color"
                                                            value="{{ $theme['primary_color'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="primary_color_text" name="primary_color_text"
                                                            value="{{ $theme['primary_color'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('secondary_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="secondary_color" name="secondary_color"
                                                            value="{{ $theme['secondary_color'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="secondary_color_text" name="secondary_color_text"
                                                            value="{{ $theme['secondary_color'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('accent_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="accent_color" name="accent_color"
                                                            value="{{ $theme['accent_color'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="accent_color_text" name="accent_color_text"
                                                            value="{{ $theme['accent_color'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('background_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="bg_color" name="bg_color"
                                                            value="{{ $theme['bg_color'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="bg_color_text" name="bg_color_text"
                                                            value="{{ $theme['bg_color'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('surface_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="surface_color" name="surface_color"
                                                            value="{{ $theme['surface_color'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="surface_color_text" name="surface_color_text"
                                                            value="{{ $theme['surface_color'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('text_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="text_color" name="text_color"
                                                            value="{{ $theme['text_color'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="text_color_text" name="text_color_text"
                                                            value="{{ $theme['text_color'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('header_background') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="header_bg" name="header_bg"
                                                            value="{{ $theme['header_bg'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="header_bg_text" name="header_bg_text"
                                                            value="{{ $theme['header_bg'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('header_text_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="header_text" name="header_text"
                                                            value="{{ $theme['header_text'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="header_text_text" name="header_text_text"
                                                            value="{{ $theme['header_text'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('footer_background') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="footer_bg" name="footer_bg"
                                                            value="{{ $theme['footer_bg'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="footer_bg_text" name="footer_bg_text"
                                                            value="{{ $theme['footer_bg'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('footer_text_color') }}</label>
                                                    <div class="input-group">
                                                        <input type="color" id="footer_text" name="footer_text"
                                                            value="{{ $theme['footer_text'] }}"
                                                            class="form-control color-picker">
                                                        <input type="text" id="footer_text_text" name="footer_text_text"
                                                            value="{{ $theme['footer_text'] }}"
                                                            class="form-control hex-input"
                                                            placeholder="#000000">
                                                    </div>
                                                </div>

                                                <!-- Border Radius -->
                                                <div class="col-12 mb-3">
                                                    <label class="form-label d-flex justify-content-between align-items-center">
                                                        {{ translate('border_radius') }}
                                                        <span id="radius-value">{{ $theme['border_radius'] }}</span>
                                                    </label>
                                                    <input type="range" id="border_radius" name="border_radius"
                                                        min="0" max="24" step="1"
                                                        value="{{ $theme['border_radius'] === '0px' ? 0 : (float) str_replace('px', '', $theme['border_radius']) }}"
                                                        class="form-range">
                                                    <input type="hidden" id="border_radius_text" name="border_radius"
                                                        value="{{ $theme['border_radius'] }}">
                                                </div>

                                                <!-- Font Family -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">{{ translate('font_family') }}</label>
                                                    <select id="font_family" name="font_family" class="form-select">
                                                        <option value="Inter" {{ $theme['font_family'] === 'Inter' ? 'selected' : '' }}>Inter</option>
                                                        <option value="Poppins" {{ $theme['font_family'] === 'Poppins' ? 'selected' : '' }}>Poppins</option>
                                                        <option value="Roboto" {{ $theme['font_family'] === 'Roboto' ? 'selected' : '' }}>Roboto</option>
                                                        <option value="Plus Jakarta Sans" {{ $theme['font_family'] === 'Plus Jakarta Sans' ? 'selected' : '' }}>Plus Jakarta Sans</option>
                                                        <option value="Hind Siliguri" {{ $theme['font_family'] === 'Hind Siliguri' ? 'selected' : '' }}>Hind Siliguri (Bangla+English)</option>
                                                    </select>
                                                </div>

                                                <!-- Toggles -->
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="apply_to_admin" name="apply_to_admin"
                                                            {{ $theme['apply_to_admin'] ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="apply_to_admin">
                                                            {{ translate('apply_to_admin_panel') }}
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="dark_mode" name="dark_mode"
                                                            {{ $theme['dark_mode'] ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="dark_mode">
                                                            {{ translate('dark_mode') }}
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="d-flex gap-2 mt-4">
                                                <button type="button" id="save-theme-btn"
                                                    class="btn btn-primary px-4">
                                                    <i class="tio-save me-2"></i>{{ translate('save_theme') }}
                                                </button>
                                                <button type="button" id="reset-theme-btn"
                                                    class="btn btn-danger px-4">
                                                    <i class="tio-reset me-2"></i>{{ translate('reset_to_default') }}
                                                </button>
                                                <button type="button" id="export-json-btn"
                                                    class="btn btn-outline-secondary px-4">
                                                    <i class="tio-download me-2"></i>{{ translate('export_json') }}
                                                </button>
                                                <button type="button" id="import-json-btn"
                                                    class="btn btn-outline-secondary px-4">
                                                    <i class="tio-upload me-2"></i>{{ translate('import_json') }}
                                                </button>
                                                <input type="file" id="import-json-file" class="d-none" accept=".json">
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Live Preview Panel -->
                            <div class="col-lg-4">
                                <div class="card h-100">
                                    <div class="card-header bg-light">
                                        <h5 class="card-title mb-0">{{ translate('live_preview') }}</h5>
                                    </div>
                                    <div class="card-body p-3" id="live-preview" style="min-height: 500px; background: var(--theme-surface); border: 1px solid var(--theme-primary); border-radius: var(--theme-radius);">
                                        <!-- Mock Navbar -->
                                        <nav class="navbar navbar-expand-lg mb-3 p-2"
                                            style="background: var(--theme-header-bg); color: var(--theme-header-text); border-radius: var(--theme-radius);">
                                            <div class="container-fluid">
                                                <a class="navbar-brand" href="#" style="color: var(--theme-header-text); font-weight: bold;">eShoper</a>
                                                <button class="navbar-toggler" style="border-color: var(--theme-header-text);">
                                                    <span class="navbar-toggler-icon"></span>
                                                </button>
                                                <div class="collapse navbar-collapse">
                                                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                                                        <li class="nav-item">
                                                            <a class="nav-link" href="#" style="color: var(--theme-header-text);">Shop</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" href="#" style="color: var(--theme-header-text);">Contact</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </nav>

                                        <!-- Mock Product Card -->
                                        <div class="card mb-3"
                                            style="border: 1px solid var(--theme-primary); border-radius: var(--theme-radius); background: var(--theme-surface); color: var(--theme-text);">
                                            <div class="card-body p-3">
                                                <div class="badge mb-2"
                                                    style="background: var(--theme-accent); color: #fff; font-size: 0.75rem;">
                                                    New Arrival
                                                </div>
                                                <h5 class="card-title" style="color: var(--theme-text);">Vibrant Red & Blue Floral Melamine Plate</h5>
                                                <p class="card-text text-muted" style="color: var(--theme-text);">
                                                    A vibrant melamine plate featuring a red and blue floral design.
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center mt-3">
                                                    <span class="fw-bold" style="color: var(--theme-primary);">৳150.00</span>
                                                    <button class="btn btn-primary px-3" style="background: var(--theme-primary); border-color: var(--theme-primary); color: #fff;">
                                                        Add to Cart
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Mock Buttons -->
                                        <div class="d-flex gap-2 mb-3">
                                            <button class="btn btn-primary flex-fill" style="background: var(--theme-primary); border-color: var(--theme-primary); color: #fff; border-radius: var(--theme-radius);">
                                                Primary Button
                                            </button>
                                            <button class="btn btn-outline-secondary flex-fill" style="color: var(--theme-text); border-color: var(--theme-secondary); border-radius: var(--theme-radius);">
                                                Secondary
                                            </button>
                                        </div>

                                        <!-- Mock Badge -->
                                        <span class="badge" style="background: var(--theme-secondary); color: #fff; border-radius: var(--theme-radius);">
                                            Badge
                                        </span>

                                        <!-- Mock Footer -->
                                        <div class="mt-4 pt-3 border-top"
                                            style="border-color: var(--theme-primary); background: var(--theme-footer-bg); color: var(--theme-footer-text); border-radius: var(--theme-radius); padding: 1.5rem;">
                                            <h6 style="color: var(--theme-footer-text);">Footer</h6>
                                            <p class="small" style="color: var(--theme-footer-text); opacity: 0.8;">
                                                © 2026 eShoper. All rights reserved.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    // Sync color picker with text input
    document.querySelectorAll('.color-picker').forEach(function(picker) {
        picker.addEventListener('input', function() {
            const textId = this.id + '_text';
            const textInput = document.getElementById(textId);
            if (textInput) {
                textInput.value = this.value;
            }
            updateLivePreview();
        });
    });

    // Sync text input with color picker
    document.querySelectorAll('.hex-input').forEach(function(input) {
        input.addEventListener('input', function() {
            const colorId = this.id.replace('_text', '');
            const colorPicker = document.getElementById(colorId);
            if (colorPicker && /^#[0-9a-fA-F]{6}$/.test(this.value)) {
                colorPicker.value = this.value;
                updateLivePreview();
            }
        });
    });

    // Border radius slider
    document.getElementById('border_radius').addEventListener('input', function() {
        document.getElementById('radius-value').textContent = this.value + 'px';
        document.getElementById('border_radius_text').value = this.value + 'px';
        updateLivePreview();
    });

    // Font family change
    document.getElementById('font_family').addEventListener('change', function() {
        updateLivePreview();
    });

    // Toggle changes
    document.getElementById('apply_to_admin').addEventListener('change', updateLivePreview);
    document.getElementById('dark_mode').addEventListener('change', updateLivePreview);

    function updateLivePreview() {
        const root = document.documentElement;
        const map = {
            'primary_color': '--theme-primary',
            'secondary_color': '--theme-secondary',
            'accent_color': '--theme-accent',
            'bg_color': '--theme-bg',
            'surface_color': '--theme-surface',
            'text_color': '--theme-text',
            'header_bg': '--theme-header-bg',
            'header_text': '--theme-header-text',
            'footer_bg': '--theme-footer-bg',
            'footer_text': '--theme-footer-text',
        };

        Object.keys(map).forEach(function(key) {
            const el = document.getElementById(key);
            if (el) {
                root.style.setProperty(map[key], el.value);
            }
        });

        const radius = document.getElementById('border_radius_text').value;
        root.style.setProperty('--theme-radius', radius);

        const font = document.getElementById('font_family').value;
        root.style.setProperty('--theme-font', font);

        // Update preview card border radius
        const preview = document.getElementById('live-preview');
        if (preview) {
            preview.style.borderRadius = radius;
        }

        // Dark mode body class
        if (document.getElementById('dark_mode').checked) {
            document.body.setAttribute('data-theme', 'dark');
        } else {
            document.body.removeAttribute('data-theme');
        }
    }

    function applyPreset(key) {
        const btn = document.getElementById('save-theme-btn');
        btn.disabled = true;
        btn.innerHTML = '<i class="tio-loader tio-spin me-2"></i>{{ translate('saving') }}...';

        fetch('{{ route('admin.business-settings.ui-themes.apply-preset', ['key' => 'PLACEHOLDER']) }}'.replace('PLACEHOLDER', key), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
        })
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="tio-save me-2"></i>{{ translate('save_theme') }}';
            if (data.status === 'success') {
                toastr.success(data.message);
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(data.message || '{{ translate('apply_failed') }}');
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = '<i class="tio-save me-2"></i>{{ translate('save_theme') }}';
            toastr.error('{{ translate('apply_failed') }}');
        });
    }

    document.getElementById('save-theme-btn').addEventListener('click', function() {
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="tio-loader tio-spin me-2"></i>{{ translate('saving') }}...';

        const formData = {};
        document.querySelectorAll('#ui-theme-form input, #ui-theme-form select').forEach(function(el) {
            if (el.type === 'checkbox') {
                formData[el.name] = el.checked ? 1 : 0;
            } else if (el.name) {
                formData[el.name] = el.value;
            }
        });

        // Ensure border_radius is stored as CSS value
        formData['border_radius'] = document.getElementById('border_radius_text').value;

        fetch('{{ route('admin.business-settings.ui-themes.update') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content'),
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="tio-save me-2"></i>{{ translate('save_theme') }}';
            if (data.status === 'success') {
                toastr.success(data.message);
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(data.message || '{{ translate('save_failed') }}');
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = '<i class="tio-save me-2"></i>{{ translate('save_theme') }}';
            toastr.error('{{ translate('save_failed') }}');
        });
    });

    document.getElementById('reset-theme-btn').addEventListener('click', function() {
        if (!confirm('{{ translate('are_you_sure_reset') }}')) {
            return;
        }
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="tio-loader tio-spin me-2"></i>{{ translate('resetting') }}...';

        fetch('{{ route('admin.business-settings.ui-themes.reset') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content'),
                'Accept': 'application/json'
            },
        })
        .then(response => response.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="tio-reset me-2"></i>{{ translate('reset_to_default') }}';
            if (data.status === 'success') {
                toastr.success(data.message);
                setTimeout(() => location.reload(), 800);
            } else {
                toastr.error(data.message || '{{ translate('reset_failed') }}');
            }
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = '<i class="tio-reset me-2"></i>{{ translate('reset_to_default') }}';
            toastr.error('{{ translate('reset_failed') }}');
        });
    });

    // Export JSON
    document.getElementById('export-json-btn').addEventListener('click', function() {
        const formData = {};
        document.querySelectorAll('#ui-theme-form input, #ui-theme-form select').forEach(function(el) {
            if (el.type === 'checkbox') {
                formData[el.name] = el.checked ? 1 : 0;
            } else if (el.name) {
                formData[el.name] = el.value;
            }
        });
        formData['border_radius'] = document.getElementById('border_radius_text').value;

        const blob = new Blob([JSON.stringify(formData, null, 2)], {type: 'application/json'});
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'eshoper-ui-theme.json';
        a.click();
        URL.revokeObjectURL(url);
    });

    // Import JSON
    document.getElementById('import-json-btn').addEventListener('click', function() {
        document.getElementById('import-json-file').click();
    });

    document.getElementById('import-json-file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(ev) {
            try {
                const data = JSON.parse(ev.target.result);
                // Apply to form controls
                Object.keys(data).forEach(function(key) {
                    const el = document.getElementById(key);
                    if (!el) return;
                    if (el.type === 'checkbox') {
                        el.checked = data[key] == 1 || data[key] === true;
                    } else if (el.tagName === 'SELECT') {
                        el.value = data[key];
                    } else if (el.id.endsWith('_text')) {
                        el.value = data[key];
                        const colorId = el.id.replace('_text', '');
                        const cp = document.getElementById(colorId);
                        if (cp) cp.value = data[key];
                    } else if (el.id === 'border_radius') {
                        el.value = data[key] ? parseFloat(data[key]) : 0;
                        document.getElementById('radius-value').textContent = data[key];
                    } else {
                        el.value = data[key];
                    }
                });
                updateLivePreview();
                toastr.success('{{ translate('imported_successfully') }}');
            } catch (err) {
                toastr.error('{{ translate('invalid_json_file') }}');
            }
        };
        reader.readAsText(file);
    });

    // Initialize live preview on load
    updateLivePreview();
</script>
@endpush