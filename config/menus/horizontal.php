<?php

return [

    'menu' => [

        [
            'name' => 'Dashboard',
            'icon' => 'menu-icon icon-base ti tabler-dashboard',
            'slug' => 'dashboard',
            'permission' => 'dashboard.view',
            'submenu' => [
                [
                    'url' => '/dashboard/overview',
                    'name' => 'Overview',
                    'icon' => 'menu-icon icon-base ti tabler-chart-pie',
                    'slug' => 'dashboard-overview',
                    'permission' => '',

                ],
                [
                    'url' => '/dashboard/analytics',
                    'name' => 'Analytics',
                    'icon' => 'menu-icon icon-base ti tabler-chart-line',
                    'slug' => 'dashboard-analytics',
                    'permission' => 'tax_category.list',
                ],
                [
                    'url' => '/dashboard/reports',
                    'name' => 'Quick Reports',
                    'icon' => 'menu-icon icon-base ti tabler-file-analytics',
                    'slug' => 'dashboard-reports',
                    'permission' => 'tax_categories.viewAny',
                ],
            ],
        ],

        // [
        //     'name' => 'Sales',
        //     'icon' => 'menu-icon icon-base ti tabler-currency-dollar',
        //     'slug' => 'sales',
        //     'submenu' => [
        //         [
        //             'url' => '/sales/quotations',
        //             'name' => 'Quotations',
        //             'icon' => 'menu-icon icon-base ti tabler-file-text',
        //             'slug' => 'sales-quotations',
        //         ],
        //         [
        //             'url' => '/sales/orders',
        //             'name' => 'Sales Orders',
        //             'icon' => 'menu-icon icon-base ti tabler-shopping-cart',
        //             'slug' => 'sales-orders',
        //         ],
        //         [
        //             'url' => '/sales/invoices',
        //             'name' => 'Invoices',
        //             'icon' => 'menu-icon icon-base ti tabler-file-invoice',
        //             'slug' => 'sales-invoices',
        //         ],
        //         [
        //             'url' => '/sales/customers',
        //             'name' => 'Customers',
        //             'icon' => 'menu-icon icon-base ti tabler-users',
        //             'slug' => 'sales-customers',
        //         ],
        //         [
        //             'url' => '/sales/products',
        //             'name' => 'Products',
        //             'icon' => 'menu-icon icon-base ti tabler-package',
        //             'slug' => 'sales-products',
        //         ],
        //     ],
        // ],

        // [
        //     'name' => 'Purchase',
        //     'icon' => 'menu-icon icon-base ti tabler-truck',
        //     'slug' => 'purchase',
        //     'submenu' => [
        //         [
        //             'url' => '/purchase/orders',
        //             'name' => 'Purchase Orders',
        //             'icon' => 'menu-icon icon-base ti tabler-file-text',
        //             'slug' => 'purchase-orders',
        //         ],
        //         [
        //             'url' => '/purchase/bills',
        //             'name' => 'Bills',
        //             'icon' => 'menu-icon icon-base ti tabler-file-invoice',
        //             'slug' => 'purchase-bills',
        //         ],
        //         [
        //             'url' => '/purchase/vendors',
        //             'name' => 'Vendors',
        //             'icon' => 'menu-icon icon-base ti tabler-building-store',
        //             'slug' => 'purchase-vendors',
        //         ],
        //         [
        //             'url' => '/purchase/payments',
        //             'name' => 'Payments',
        //             'icon' => 'menu-icon icon-base ti tabler-credit-card',
        //             'slug' => 'purchase-payments',
        //         ],
        //     ],
        // ],

        // [
        //     'name' => 'Inventory',
        //     'icon' => 'menu-icon icon-base ti tabler-box',
        //     'slug' => 'inventory',
        //     'submenu' => [
        //         [
        //             'url' => '/inventory/items',
        //             'name' => 'Items',
        //             'icon' => 'menu-icon icon-base ti tabler-package',
        //             'slug' => 'inventory-items',
        //         ],
        //         [
        //             'url' => '/inventory/categories',
        //             'name' => 'Categories',
        //             'icon' => 'menu-icon icon-base ti tabler-category',
        //             'slug' => 'inventory-categories',
        //         ],
        //         [
        //             'url' => '/inventory/stock-adjustments',
        //             'name' => 'Stock Adjustments',
        //             'icon' => 'menu-icon icon-base ti tabler-adjustments',
        //             'slug' => 'inventory-stock-adjustments',
        //         ],
        //         [
        //             'url' => '/inventory/warehouses',
        //             'name' => 'Warehouses',
        //             'icon' => 'menu-icon icon-base ti tabler-building-warehouse',
        //             'slug' => 'inventory-warehouses',
        //         ],
        //     ],
        // ],

        // [
        //     'name' => 'Accounts',
        //     'icon' => 'menu-icon icon-base ti tabler-wallet',
        //     'slug' => 'accounts',
        //     'submenu' => [
        //         [
        //             'url' => '/accounts/chart',
        //             'name' => 'Chart of Accounts',
        //             'icon' => 'menu-icon icon-base ti tabler-hierarchy',
        //             'slug' => 'accounts-chart',
        //         ],
        //         [
        //             'url' => '/accounts/journal-entries',
        //             'name' => 'Journal Entries',
        //             'icon' => 'menu-icon icon-base ti tabler-notebook',
        //             'slug' => 'accounts-journal-entries',
        //         ],
        //         [
        //             'url' => '/accounts/cash-bank',
        //             'name' => 'Cash & Bank',
        //             'icon' => 'menu-icon icon-base ti tabler-cash',
        //             'slug' => 'accounts-cash-bank',
        //         ],
        //         [
        //             'url' => '/accounts/trial-balance',
        //             'name' => 'Trial Balance',
        //             'icon' => 'menu-icon icon-base ti tabler-scale',
        //             'slug' => 'accounts-trial-balance',
        //         ],
        //         [
        //             'url' => '/accounts/profit-loss',
        //             'name' => 'Profit & Loss',
        //             'icon' => 'menu-icon icon-base ti tabler-report-money',
        //             'slug' => 'accounts-profit-loss',
        //         ],
        //         [
        //             'url' => '/accounts/balance-sheet',
        //             'name' => 'Balance Sheet',
        //             'icon' => 'menu-icon icon-base ti tabler-report-analytics',
        //             'slug' => 'accounts-balance-sheet',
        //         ],
        //     ],
        // ],

        [
            'name' => 'Reports',
            'icon' => 'menu-icon icon-base ti tabler-report',
            'slug' => 'reports',
            'submenu' => [
                [
                    'url' => '/reports/sales',
                    'name' => 'Sales Reports',
                    'icon' => 'menu-icon icon-base ti tabler-report-search',
                    'slug' => 'reports-sales',
                ],
                [
                    'url' => '/reports/purchase',
                    'name' => 'Purchase Reports',
                    'icon' => 'menu-icon icon-base ti tabler-report-analytics',
                    'slug' => 'reports-purchase',
                ],
                [
                    'url' => '/reports/inventory',
                    'name' => 'Inventory Reports',
                    'icon' => 'menu-icon icon-base ti tabler-report',
                    'slug' => 'reports-inventory',
                ],
                [
                    'url' => '/reports/tax',
                    'name' => 'Tax Reports',
                    'icon' => 'menu-icon icon-base ti tabler-receipt-tax',
                    'slug' => 'reports-tax',
                ],
            ],
        ],

        // [
        //     'name' => 'Settings',
        //     'icon' => 'menu-icon icon-base ti tabler-settings',
        //     'slug' => 'settings',
        //     'submenu' => [
        //         [
        //             'url' => '/settings/company',
        //             'name' => 'Company Settings',
        //             'icon' => 'menu-icon icon-base ti tabler-building',
        //             'slug' => 'settings-company',
        //         ],
        //         [
        //             'url' => '/settings/users',
        //             'name' => 'Users & Roles',
        //             'icon' => 'menu-icon icon-base ti tabler-users',
        //             'slug' => 'settings-users',
        //         ],
        //         [
        //             'url' => '/settings/taxes',
        //             'name' => 'Taxes',
        //             'icon' => 'menu-icon icon-base ti tabler-receipt-tax',
        //             'slug' => 'settings-taxes',
        //         ],
        //         [
        //             'url' => '/settings/preferences',
        //             'name' => 'Preferences',
        //             'icon' => 'menu-icon icon-base ti tabler-adjustments-alt',
        //             'slug' => 'settings-preferences',
        //         ],
        //     ],
        // ],
        [
            'name' => 'Masters',
            'icon' => 'menu-icon icon-base ti tabler-database',
            'slug' => 'masters',
            'submenu' => [
                [
                    'url' => 'masters/accounts',
                    'name' => 'Accounts',
                    'icon' => 'menu-icon icon-base ti tabler-credit-card',
                    'slug' => 'accounts.index',
                    'permission' => 'account.list',
                ],
                [
                    'url' => 'masters/account-groups',
                    'name' => 'Account Groups',
                    'icon' => 'menu-icon icon-base ti tabler-hierarchy',
                    'slug' => 'account-groups.index',
                    'permission' => 'account_group.list',
                ],
                [
                    'url' => 'masters/bill-sundries',
                    'name' => 'Bill Sundries',
                    'icon' => 'menu-icon icon-base ti tabler-receipt-2',
                    'slug' => 'bill-sundries.index',
                    'permission' => 'bill_sundry.list',
                ],
                [
                    'url' => 'masters/bank-configurations',
                    'name' => 'Bank Configuration',
                    'icon' => 'menu-icon icon-base ti tabler-building-bank',
                    'slug' => 'bank-configurations.index',
                    'permission' => 'bank_configuration.list',
                ],
                [
                    'url' => 'masters/brokers',
                    'name' => 'Broker',
                    'icon' => 'menu-icon icon-base ti tabler-user', 
                    'slug' => 'brokers.index',
                    'permission' => 'broker.list',
                ],
                [

                    'url' => 'masters/conditions',
                    'name' => 'Conditions',
                    'icon' => 'menu-icon icon-base ti tabler-check',
                    'slug' => 'conditions.index',
                    'permission' => 'condition.list',
                ],
                [
                    'name' => 'Items & Item Groups',
                    'icon' => 'menu-icon icon-base ti tabler-package',
                    'slug' => ['item-groups.index', 'items.index'],
                    'submenu' => [
                        [
                            'url' => 'masters/items',
                            'name' => 'Items',
                            'icon' => 'menu-icon icon-base ti tabler-package',
                            'slug' => 'items.index',
                            'permission' => 'item.list',
                        ],
                        [
                            'url' => 'masters/item-groups',
                            'name' => 'Item Groups',
                            'icon' => 'menu-icon icon-base ti tabler-package',
                            'slug' => 'item-groups.index',
                            'permission' => 'item_group.list',
                        ],
                    ],
                ],

                [
                    'name' => 'Voucher Types',
                    'icon' => 'menu-icon icon-base ti tabler-receipt-2',
                    'slug' => ['purchase-types.index', 'sale-types.index'],
                    'submenu' => [
                        [
                            'url' => 'masters/purchase-types',
                            'name' => 'Purchase Types',
                            'icon' => 'menu-icon icon-base ti tabler-receipt-2',
                            'slug' => 'purchase-types.index',
                            'permission' => 'purchase_type.list',
                        ],
                        [
                            'url' => 'masters/sale-types',
                            'name' => 'Sale Types',
                            'icon' => 'menu-icon icon-base ti tabler-receipt',
                            'slug' => 'sale-types.index',
                            'permission' => 'sale_type.list',
                        ],
                    ],
                ],
                
                
                [
                    'url' => 'masters/tax-categories',
                    'name' => 'Tax Categories',
                    'icon' => 'menu-icon icon-base ti tabler-percentage',
                    'slug' => 'tax-categories.index',
                    'permission' => 'tax_category.list',
                ],
                [
                    'name' => 'Units & Unit Conversions',
                    'icon' => 'menu-icon icon-base ti tabler-ruler',
                    'slug' => ['units.index', 'unit-conversions.index'],
                    'submenu' => [
                        [
                            'url' => 'masters/units',
                            'name' => 'Units',
                            'icon' => 'menu-icon icon-base ti tabler-ruler',
                            'slug' => 'units.index',
                            'permission' => 'unit.list',
                        ],
                        [
                            'url' => 'masters/unit-conversions',
                            'name' => 'Unit Conversions',
                            'icon' => 'menu-icon icon-base ti tabler-exchange',
                            'slug' => 'unit-conversions.index',
                            'permission' => 'unit_conversion.list',
                        ],
                    ],
                ],
                
                [
                    'name' => 'Dairy Analysis Parameter',
                    'icon' => 'menu-icon icon-base ti tabler-home',
                    'slug' => ['elements.index', 'dairy-parameters.index'],
                    'permission' => ['unit.list', 'dairy_parameter.list'],
                    'submenu' => [
                        [
                            'url' => 'masters/elements',
                            'name' => 'Elements',
                            'icon' => 'menu-icon icon-base ti tabler-atom',
                            'slug' => 'elements.index',
                            'permission' => 'element.list',
                        ],
                        [
                            'url' => 'masters/dairy-parameters',
                            'name' => 'Dairy Parameter',
                            'icon' => 'menu-icon icon-base ti tabler-home-2',
                            'slug' => 'dairy-parameters.index',
                            'permission' => 'dairy_parameter.list',
                        ],
                    ],
                ],
                [
                    'url' => 'masters/destinations',
                    'name' => 'Destination',
                    'icon' => 'menu-icon icon-base ti tabler-map-pin',
                    'slug' => 'destinations.index',
                    'permission' => 'destination.list',
                ],
                [
                    'url' => 'masters/godowns',
                    'name' => 'Godowns',
                    'icon' => 'menu-icon icon-base ti tabler-building-warehouse',
                    'slug' => 'godowns.index',
                    'permission' => 'godown.list',
                ],
                [
                    'url' => 'masters/payee-categories',
                    'name' => 'Payee Categories',
                    'icon' => 'menu-icon icon-base ti tabler-cash',
                    'slug' => 'payee-categories.index',
                    'permission' => 'payee_category.list',
                ],
                [
                    'url' => 'masters/tds-categories',
                    'name' => 'TDS Categories',
                    'icon' => 'menu-icon icon-base ti tabler-report-search',
                    'slug' => 'tds-categories.index',
                    'permission' => 'tds_category.list',
                ],

            ],

        ],
        [
            'name' => 'Purchase',
            'icon' => 'menu-icon icon-base ti tabler-shopping-cart',
            'slug' => 'purchase',
            'submenu' => [
                [
                    'name' => 'Purchase Orders',
                    'url' => 'vouchers/purchase-orders/create',
                    'icon' => 'menu-icon icon-base ti tabler-file-text',
                    'slug' => 'purchase-orders.create',
                    'permission' => 'purchase_order.create',
                ],
                [
                    'name' => 'Purchase Orders List',
                    'url' => 'vouchers/purchase-orders',
                    'icon' => 'menu-icon icon-base ti tabler-file-text',
                    'slug' => 'purchase-orders.list',
                    'permission' => 'purchase_order.list',
                ],
            ],
        ],
        [
            'name' => 'Administration',
            'icon' => 'menu-icon icon-base ti tabler-database',
            'slug' => 'masters',
            'submenu' => [
                                
            ]
        ],

        // [
        //     'name' => 'Setup',
        //     'icon' => 'menu-icon icon-base ti tabler-settings',
        //     'slug' => 'setups',
        //     'submenu' => [
        //         [
        //             'name' => 'Roles',
        //             'url' => 'masters/roles',
        //             'icon' => 'menu-icon icon-base ti tabler-shield',
        //             'slug' => 'roles.index',
        //             'permission' => 'role.list',
        //         ],
        //         [
        //             'name' => 'Users',
        //             'url' => 'users/index',
        //             'icon' => 'menu-icon icon-base ti tabler-users',
        //             'slug' => 'users.index',
        //             'permission' => 'user.list',
        //         ],
        //     ],
            
        // ],

        [
            'name' => 'Analysis',
            'icon' => 'menu-icon icon-base ti tabler-chart-bar',
            'slug' => 'analysis',
            'submenu' => [
                [
                    'name' => 'Dairy Analysis',
                    'url' => 'analysis/dairy-analysis',
                    'icon' => 'menu-icon icon-base ti tabler-chart-line',
                    'slug' => 'dairy-analysis.index',
                    'permission' => 'purchase_order.create',
                ],
            ],
        ],

    ],

];
