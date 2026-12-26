<?php

return [
    [
        'key' => 'workspace',
        'label' => 'views.navigation.workspace',
        'items' => [
            ['label' => 'views.navigation.home', 'route' => 'home', 'icon' => 'home'],
            ['label' => 'views.navigation.announcements', 'route' => 'announcements', 'icon' => 'megaphone', 'can' => 'announcements.view', 'active' => ['admin.announcements.*'], 'description' => 'views.navigation.announcements_description'],
            ['label' => 'views.navigation.example', 'route' => 'member.example', 'icon' => 'star', 'can' => 'members.view', 'description' => 'views.navigation.example_description'],
        ],
    ],
    [
        'label' => 'views.backend.section.navigation.sub_header_1',
        'can' => 'admin-area',
        'items' => [
            ['label' => 'views.backend.section.navigation.menu_0_1', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'can' => 'admin.access'],
            ['label' => 'views.navigation.manage_announcements', 'route' => 'admin.announcements.index', 'icon' => 'megaphone', 'can' => 'announcements.manage', 'unless' => 'announcements.view', 'active' => ['admin.announcements.*']],
            ['label' => 'views.backend.section.navigation.menu_1_1', 'route' => 'admin.users', 'icon' => 'users', 'can' => 'users.manage', 'active' => ['admin.users.create', 'admin.users.show', 'admin.users.edit']],
            ['label' => 'views.backend.section.navigation.menu_1_4', 'route' => 'admin.roles.index', 'icon' => 'shield', 'can' => 'roles.manage', 'active' => ['admin.roles.*']],
            ['label' => 'views.admin.apps.title', 'route' => 'admin.apps.index', 'icon' => 'edit', 'can' => 'apps.manage', 'active' => ['admin.apps.*']],
            ['label' => 'views.admin.agent_releases.title', 'route' => 'admin.agent-releases.index', 'icon' => 'upload', 'can' => 'agent-releases.manage', 'active' => ['admin.agent-releases.*']],
            ['label' => 'views.admin.configurations.title', 'route' => 'admin.configurations.index', 'icon' => 'settings', 'can' => 'configurations.manage', 'active' => ['admin.configurations.*']],
            ['label' => 'views.admin.devices.title', 'route' => 'admin.devices.index', 'icon' => 'smartphone', 'can' => 'devices.manage', 'active' => ['admin.devices.*']],
            ['label' => 'views.backend.section.navigation.menu_1_5', 'route' => 'admin.permissions', 'icon' => 'lock', 'can' => 'roles.manage', 'active' => ['admin.permissions.*']],
            ['label' => 'views.backend.section.navigation.menu_1_2', 'route' => 'admin.membership', 'icon' => 'key', 'can' => 'membership.manage', 'licensing' => true],
        ],
    ],
    [
        'label' => 'views.backend.section.navigation.sub_header_2',
        'can' => 'admin-area',
        'items' => [
            ['label' => 'views.backend.section.navigation.menu_2_2', 'route' => 'admin.activity', 'icon' => 'restore', 'can' => 'activity.view'],
            ['label' => 'views.backend.section.navigation.menu_2_1', 'route' => 'log-viewer.index', 'icon' => 'logs', 'can' => 'viewLogViewer'],
        ],
    ],
];