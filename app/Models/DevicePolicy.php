<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'device_id', 'revision', 'kiosk_enabled', 'kiosk_type', 'url',
    'allowed_origins', 'allowed_apps', 'library_items',
    'launcher_background_color', 'launcher_background',
    'launcher_auto_grant_permissions', 'orientation', 'keep_screen_on',
    'sync_interval_minutes', 'default_volume', 'default_brightness',
    'admin_pin_hash',
    // --- Control parental / MDM completo ---
    'blocked_apps', 'disabled_apps', 'whitelist_mode', 'disable_installs',
    'blocked_sites', 'vpn_enabled', 'dns_primary', 'dns_secondary',
    'lock_settings', 'disable_status_bar', 'disable_screenshot',
    'disable_camera', 'disable_usb', 'block_settings_access',
    'curfew_enabled', 'curfew_time', 'curfew_password_hash',
    'uninstall_password_hash', 'uninstall_protection_enabled',
    'tamper_lockdown', 'block_self_uninstall', 'mdm_package_name',
    'blocked_activities',
])]
class DevicePolicy extends Model
{
    protected function casts(): array
    {
        return [
            'kiosk_enabled' => 'boolean',
            'allowed_origins' => 'array',
            'allowed_apps' => 'array',
            'library_items' => 'array',
            'launcher_background' => 'array',
            'launcher_auto_grant_permissions' => 'boolean',
            'keep_screen_on' => 'boolean',
            'sync_interval_minutes' => 'integer',
            'default_volume' => 'integer',
            'default_brightness' => 'integer',

            // --- Nuevos casts ---
            'blocked_apps' => 'array',
            'disabled_apps' => 'array',
            'blocked_sites' => 'array',
            'blocked_activities' => 'array',
            'whitelist_mode' => 'boolean',
            'disable_installs' => 'boolean',
            'vpn_enabled' => 'boolean',
            'lock_settings' => 'boolean',
            'disable_status_bar' => 'boolean',
            'disable_screenshot' => 'boolean',
            'disable_camera' => 'boolean',
            'disable_usb' => 'boolean',
            'block_settings_access' => 'boolean',
            'curfew_enabled' => 'boolean',
            'uninstall_protection_enabled' => 'boolean',
            'tamper_lockdown' => 'boolean',
            'block_self_uninstall' => 'boolean',
        ];
    }
}