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
                'label' => 'Categories',
                'icon' => 'fa fa-sitemap',
                'route' => 'lab-categories.index',
            ],
            [
                'label' => 'Services',
                'icon' => 'fa fa-gears',
                'route' => 'services.index',
            ],
            [
                'label' => 'Configure',
                'icon' => 'fa fa-money',
                'route' => 'lab-tests.index',
            ],
            [
                'label' => 'Medicine Categories',
                'icon' => 'fa fa-tags',
                'route' => 'medicine-categories.index',
            ],
            [
                'label' => 'Medicines',
                'icon' => 'fa fa-medkit',
                'route' => 'medicines.index',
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
                'label' => 'Messages',
                'icon' => 'fa fa-comments',
                'route' => 'chat.index',
            ],
            [
                'label' => 'Order Sheets',
                'icon' => 'fa fa-file-text-o',
                'route' => 'doctor.orders.index',
            ],
            [
                'label' => 'Report',
                'icon' => 'fa fa-file-text-o',
                'route' => 'reports',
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
            [
                'label' => 'Quick Services',
                'icon' => 'fa fa-bolt',
                'route' => 'quick-work.index',
            ],
            [
                'label' => 'Messages',
                'icon' => 'fa fa-comments',
                'route' => 'chat.index',
            ],
            [
                'label' => 'Ordersheet',
                'icon' => 'fa fa-clipboard',
                'route' => 'nurse.orders.index',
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

            [
                'label' => 'Order Sheets',
                'icon' => 'fa fa-file-text-o',
                'route' => 'cashier.orders.index',
            ],

            [
                'label' => 'Quick / Counter Services',
                'icon' => 'fa fa-stethoscope',
                'route' => 'cashier.quick-services.index',
            ],

            [
                'label' => 'Messages',
                'icon' => 'fa fa-comments',
                'route' => 'chat.index',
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
            [
                'label' => 'Quick Services',
                'icon' => 'fa fa-bolt',
                'route' => 'quick-work.index',
            ],
            [
                'label' => 'Messages',
                'icon' => 'fa fa-comments',
                'route' => 'chat.index',
            ],
            [
                'label' => 'Order Sheets',
                'icon' => 'fa fa-file-text-o',
                'route' => 'laboratorist.orders.index',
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

];