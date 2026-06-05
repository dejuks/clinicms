<?php

return [

    'admin' => [
        'title' => 'MAIN MENU',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'fa fa-home',
                'route' => 'admin.dashboard',
            ],
            [
                'label' => 'User Management',
                'icon' => 'fa fa-users',
                'route' => 'users.index',
            ],
            [
                'label' => 'Patients',
                'icon' => 'fa fa-user-md',
                'route' => 'patients.index',
            ],
            [
                'label' => 'Settings',
                'icon' => 'fa fa-cog',
                'route' => 'settings.index',
            ],
        ],
    ],

    'doctor' => [
        'title' => 'DOCTOR MENU',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'fa fa-home',
                'route' => 'doctor.dashboard',
            ],
            [
                'label' => 'Patients',
                'icon' => 'fa fa-user-md',
                'route' => 'doctor.patients',
            ],
            [
                'label' => 'Laboratory Results',
                'icon' => 'fa fa-microchip',
                'route' => 'doctor.lab.results',
            ],
            [
                'label' => 'Orders Sheet',
                'icon' => 'fa fa-commenting-o',
                'route' => 'doctor.orders.index',
            ],
        ],
    ],

    'nurse' => [
        'title' => 'NURSE MENU',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'fa fa-home',
                'route' => 'nurse.dashboard',
            ],
            [
                'label' => 'Patients',
                'icon' => 'fa fa-bed',
                'route' => 'nurse.patients',
            ],
            //patient.records.index
        ],
    ],

    'cashier' => [
        'title' => 'CASHIER MENU',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'fa fa-home',
                'route' => 'cashier.dashboard',
            ],
            [
                'label' => 'Patients',
                'icon' => 'fa fa-wheelchair',
                'route' => 'patients.index',
            ],
            [
                'label' => 'Patients Billing',
                'icon' => 'fa fa-money',
                'route' => 'cashier.lab.index',
            ],
        ],
    ],

    'laboratory' => [
        'title' => 'LAB MENU',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'fa fa-home',
                'route' => 'lab.dashboard',
            ],
            [
                'label' => 'Patients',
                'icon' => 'fa fa-flask',
                'route' => 'laboratorist.lab.index',
            ],
        ],
    ],

    'pharmacy' => [
        'title' => 'PHARMACY MENU',
        'items' => [
            [
                'label' => 'Dashboard',
                'icon' => 'fa fa-home',
                'route' => 'pharmacy.dashboard',
            ],
            [
                'label' => 'Patients',
                'icon' => 'fa fa-medkit',
                'route' => 'patients.index',
            ],
        ],
    ],

    'common' => [
        'title' => 'REPORTS',
        'items' => [
            [
                'label' => 'Reports',
                'icon' => 'fa fa-bar-chart',
                'route' => 'reports.index',
            ],
        ],
    ],
];
