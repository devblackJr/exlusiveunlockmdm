<?php

return [
    'organization_name' => env('MDM_ORGANIZATION_NAME', 'ExclusiveUnlock'),
    'version' => '0.4.0',
    'base_url' => env('MDM_BASE_URL', env('APP_URL', 'https://exclusiveunlock.xyz')),
    'apk_path' => env('MDM_APK_PATH') ?: base_path('mdm/app/build/outputs/apk/debug/app-debug.apk'),
    'android_apk_path' => env('MDM_ANDROID_APK_PATH') ?: base_path('mdm/app/build/outputs/apk/debug/app-debug.apk'),
    'agent_version' => env('MDM_AGENT_VERSION', '0.1.0-dev'),
    'agent_version_code' => (int) env('MDM_AGENT_VERSION_CODE', 1),
    'enrollment_ttl_hours' => (int) env('MDM_ENROLLMENT_TTL_HOURS', env('MDM_ENROLLMENT_TTL', 24)),
    'bootstrap_admin_email' => env('MDM_BOOTSTRAP_ADMIN_EMAIL'),
    'bootstrap_admin_password' => env('MDM_BOOTSTRAP_ADMIN_PASSWORD'),
];