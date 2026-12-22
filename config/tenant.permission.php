<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tenant Permission Guard
    |--------------------------------------------------------------------------
    |
    | The guard used when registering permissions for tenant roles.
    |
    */

    'guard' => 'tenant',

    /*
    |--------------------------------------------------------------------------
    | Tenant Permission Groups
    |--------------------------------------------------------------------------
    |
    | This is the single source of truth for every permission that can be
    | assigned to a tenant role. The list mirrors the tenant `permissions`
    | table; permissions are registered on demand when a role is created or
    | updated with the selected permissions.
    |
    */

    'groups' => [

        'accounting' => [
            'id' => 'accounting',
            'title' => 'Accounting',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'account',
                    'title' => 'Account',
                    'permissions' => [
                        ['key' => 'accounting:account:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:account:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:account:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:account:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'cashDeposit',
                    'title' => 'CashDeposit',
                    'permissions' => [
                        ['key' => 'accounting:cashDeposit:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:cashDeposit:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:cashDeposit:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:cashDeposit:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'accounting:cashDeposit:print', 'action' => 'print', 'label' => 'Print'],
                        ['key' => 'accounting:cashDeposit:verify', 'action' => 'verify', 'label' => 'Verify'],
                    ],
                ],
                [
                    'id' => 'depre',
                    'title' => 'Depre',
                    'permissions' => [
                        ['key' => 'accounting:depre:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:depre:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:depre:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:depre:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'dr-consultation',
                    'title' => 'Dr Consultation',
                    'permissions' => [
                        ['key' => 'accounting:dr-consultation:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:dr-consultation:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:dr-consultation:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'expense',
                    'title' => 'Expense',
                    'permissions' => [
                        ['key' => 'accounting:expense:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:expense:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:expense:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:expense:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'expenseCategory',
                    'title' => 'ExpenseCategory',
                    'permissions' => [
                        ['key' => 'accounting:expenseCategory:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:expenseCategory:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:expenseCategory:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:expenseCategory:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'incomeCategory',
                    'title' => 'IncomeCategory',
                    'permissions' => [
                        ['key' => 'accounting:incomeCategory:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:incomeCategory:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:incomeCategory:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:incomeCategory:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'invoice',
                    'title' => 'Invoice',
                    'permissions' => [
                        ['key' => 'accounting:invoice:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:invoice:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:invoice:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:invoice:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'accounting:invoice:decrease-increase', 'action' => 'decrease-increase', 'label' => 'Decrease Increase'],
                        ['key' => 'accounting:invoice:delete-item', 'action' => 'delete-item', 'label' => 'Delete Item'],
                        ['key' => 'accounting:invoice:disable-edit-daily-date', 'action' => 'disable-edit-daily-date', 'label' => 'Disable Edit Daily Date'],
                        ['key' => 'accounting:invoice:disable-edit-date-paid', 'action' => 'disable-edit-date-paid', 'label' => 'Disable Edit Date Paid'],
                        ['key' => 'accounting:invoice:lock-service-product', 'action' => 'lock-service-product', 'label' => 'Lock Service Product'],
                        ['key' => 'accounting:invoice:view-base-doctor', 'action' => 'view-base-doctor', 'label' => 'View Base Doctor'],
                    ],
                ],
                [
                    'id' => 'depreciation',
                    'title' => 'Depreciation',
                    'permissions' => [
                        ['key' => 'accounting:depreciation:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:depreciation:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:depreciation:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:depreciation:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'other-income',
                    'title' => 'Other Income',
                    'permissions' => [
                        ['key' => 'accounting:other-income:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:other-income:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:other-income:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:other-income:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'payment',
                    'title' => 'Payment',
                    'permissions' => [
                        ['key' => 'accounting:payment:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:payment:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:payment:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'accounting:payment:date', 'action' => 'date', 'label' => 'Date'],
                        ['key' => 'accounting:payment:filter-date', 'action' => 'filter-date', 'label' => 'Filter Date'],
                        ['key' => 'accounting:payment:receipt.print', 'action' => 'receipt.print', 'label' => 'Receipt Print'],
                        ['key' => 'accounting:payment:refund', 'action' => 'refund', 'label' => 'Refund'],
                    ],
                ],
                [
                    'id' => 'paymentMethod',
                    'title' => 'PaymentMethod',
                    'permissions' => [
                        ['key' => 'accounting:paymentMethod:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:paymentMethod:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:paymentMethod:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:paymentMethod:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'applicationform' => [
            'id' => 'applicationform',
            'title' => 'Applicationform',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'applicationForm',
                    'title' => 'ApplicationForm',
                    'permissions' => [
                        ['key' => 'applicationform:applicationForm:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'applicationform:applicationForm:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'applicationform:applicationForm:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'applicationform:applicationForm:print', 'action' => 'print', 'label' => 'Print'],
                    ],
                ],
            ],
        ],

        'appointment' => [
            'id' => 'appointment',
            'title' => 'Appointment',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'appointment',
                    'title' => 'Appointment',
                    'permissions' => [
                        ['key' => 'appointment:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'appointment:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'appointment:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'appointment:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'appointment:view-base-doctor', 'action' => 'view-base-doctor', 'label' => 'View Base Doctor'],
                    ],
                ],
            ],
        ],

        'ehealth' => [
            'id' => 'ehealth',
            'title' => 'Ehealth',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'ehealth',
                    'title' => 'Ehealth',
                    'permissions' => [
                        ['key' => 'ehealth:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'ehealth:activate-card', 'action' => 'activate-card', 'label' => 'Activate Card'],
                        ['key' => 'ehealth:appointment', 'action' => 'appointment', 'label' => 'Appointment'],
                        ['key' => 'ehealth:approve_reject_appointment', 'action' => 'approve_reject_appointment', 'label' => 'Approve Reject Appointment'],
                        ['key' => 'ehealth:complete_appointment', 'action' => 'complete_appointment', 'label' => 'Complete Appointment'],
                        ['key' => 'ehealth:confirm_appointment', 'action' => 'confirm_appointment', 'label' => 'Confirm Appointment'],
                        ['key' => 'ehealth:invoice', 'action' => 'invoice', 'label' => 'Invoice'],
                        ['key' => 'ehealth:message', 'action' => 'message', 'label' => 'Message'],
                        ['key' => 'ehealth:qr-payment', 'action' => 'qr-payment', 'label' => 'Qr Payment'],
                        ['key' => 'ehealth:reject_appointment', 'action' => 'reject_appointment', 'label' => 'Reject Appointment'],
                        ['key' => 'ehealth:return_card', 'action' => 'return_card', 'label' => 'Return Card'],
                        ['key' => 'ehealth:sell_card', 'action' => 'sell_card', 'label' => 'Sell Card'],
                        ['key' => 'ehealth:setting', 'action' => 'setting', 'label' => 'Setting'],
                        ['key' => 'ehealth:sold_card', 'action' => 'sold_card', 'label' => 'Sold Card'],
                        ['key' => 'ehealth:time-slot', 'action' => 'time-slot', 'label' => 'Time Slot'],
                        ['key' => 'ehealth:treatment-transaction', 'action' => 'treatment-transaction', 'label' => 'Treatment Transaction'],
                    ],
                ],
            ],
        ],

        'hospital' => [
            'id' => 'hospital',
            'title' => 'Hospital',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'category-service',
                    'title' => 'Category Service',
                    'permissions' => [
                        ['key' => 'hospital:category-service:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'hospital:category-service:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'hospital:category-service:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'hospital:category-service:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'dashboard-target',
                    'title' => 'Dashboard Target',
                    'permissions' => [
                        ['key' => 'hospital:dashboard-target:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'doctor',
                    'title' => 'Doctor',
                    'permissions' => [
                        ['key' => 'hospital:doctor:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'hospital:doctor:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'hospital:doctor:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'hospital:doctor:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'doctor-target',
                    'title' => 'Doctor Target',
                    'permissions' => [
                        ['key' => 'hospital:doctor-target:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'hospital:doctor-target:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'hospital:doctor-target:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'hospital:doctor-target:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'profile-doctor-target',
                    'title' => 'Profile Doctor Target',
                    'permissions' => [
                        ['key' => 'hospital:profile-doctor-target:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'service',
                    'title' => 'Service',
                    'permissions' => [
                        ['key' => 'hospital:service:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'hospital:service:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'hospital:service:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'hospital:service:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'target',
                    'title' => 'Target',
                    'permissions' => [
                        ['key' => 'hospital:target:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'hospital:target:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'hospital:target:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'hospital:target:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'total-invoice',
                    'title' => 'Total Invoice',
                    'permissions' => [
                        ['key' => 'hospital:total-invoice:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'treatment',
                    'title' => 'Treatment',
                    'permissions' => [
                        ['key' => 'hospital:treatment:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'hospital:treatment:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'hospital:treatment:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'hospital:treatment:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'inventory' => [
            'id' => 'inventory',
            'title' => 'Inventory',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'category-product',
                    'title' => 'Category Product',
                    'permissions' => [
                        ['key' => 'inventory:category-product:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'inventory:category-product:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'inventory:category-product:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'inventory:category-product:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'inventory',
                    'title' => 'Inventory',
                    'permissions' => [
                        ['key' => 'inventory:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'material',
                    'title' => 'Material',
                    'permissions' => [
                        ['key' => 'inventory:material:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'inventory:material:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'inventory:material:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'inventory:material:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'payment',
                    'title' => 'Payment',
                    'permissions' => [
                        ['key' => 'inventory:payment:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'inventory:payment:pay', 'action' => 'pay', 'label' => 'Pay'],
                    ],
                ],
                [
                    'id' => 'product',
                    'title' => 'Product',
                    'permissions' => [
                        ['key' => 'inventory:product:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'inventory:product:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'inventory:product:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'inventory:product:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'purchase',
                    'title' => 'Purchase',
                    'permissions' => [
                        ['key' => 'inventory:purchase:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'inventory:purchase:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'inventory:purchase:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'inventory:purchase:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'inventory:purchase:completed', 'action' => 'completed', 'label' => 'Completed'],
                    ],
                ],
                [
                    'id' => 'purchase-detail',
                    'title' => 'Purchase Detail',
                    'permissions' => [
                        ['key' => 'inventory:purchase-detail:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'inventory:purchase-detail:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'inventory:purchase-detail:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'stock',
                    'title' => 'Stock',
                    'permissions' => [
                        ['key' => 'inventory:stock:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'usage',
                    'title' => 'Usage',
                    'permissions' => [
                        ['key' => 'inventory:usage:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'inventory:usage:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'inventory:usage:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'inventory:usage:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'medicine' => [
            'id' => 'medicine',
            'title' => 'Medicine',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'medicine',
                    'title' => 'Medicine',
                    'permissions' => [
                        ['key' => 'medicine:medicine:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'medicine:medicine:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'medicine:medicine:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'medicine:medicine:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'patient' => [
            'id' => 'patient',
            'title' => 'Patient',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'medical-record',
                    'title' => 'Medical Record',
                    'permissions' => [
                        ['key' => 'patient:medical-record:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'patient',
                    'title' => 'Patient',
                    'permissions' => [
                        ['key' => 'patient:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'patient:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'patient:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'patient:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'patient:import', 'action' => 'import', 'label' => 'Import'],
                    ],
                ],
            ],
        ],

        'visit' => [
            'id' => 'visit',
            'title' => 'Visit',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'visit',
                    'title' => 'Visit',
                    'permissions' => [
                        ['key' => 'visit:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'visit:overview:view', 'action' => 'overview-view', 'label' => 'View Overview'],
                        ['key' => 'visit:intake-form:view', 'action' => 'intake-form-view', 'label' => 'View Intake Form'],
                        ['key' => 'visit:assessment:view', 'action' => 'assessment-view', 'label' => 'View Assessment'],
                        ['key' => 'visit:service-product:view', 'action' => 'service-product-view', 'label' => 'View Service/Product'],
                        ['key' => 'visit:prescription:view', 'action' => 'prescription-view', 'label' => 'View Prescription'],
                        ['key' => 'visit:treatment-procedure:view', 'action' => 'treatment-procedure-view', 'label' => 'View Treatment Procedure'],
                        ['key' => 'visit:billing:view', 'action' => 'billing-view', 'label' => 'View Billing'],
                        ['key' => 'visit:appointment:view', 'action' => 'appointment-view', 'label' => 'View Appointment'],
                    ],
                ],
            ],
        ],

        'payroll' => [
            'id' => 'payroll',
            'title' => 'Payroll',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'bonus',
                    'title' => 'Bonus',
                    'permissions' => [
                        ['key' => 'payroll:bonus:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:bonus:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:bonus:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:bonus:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'commission',
                    'title' => 'Commission',
                    'permissions' => [
                        ['key' => 'payroll:commission:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:commission:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:commission:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:commission:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'deduction',
                    'title' => 'Deduction',
                    'permissions' => [
                        ['key' => 'payroll:deduction:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:deduction:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:deduction:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:deduction:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'deduction_type',
                    'title' => 'Deduction Type',
                    'permissions' => [
                        ['key' => 'payroll:deduction_type:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:deduction_type:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:deduction_type:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:deduction_type:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'overtime',
                    'title' => 'Overtime',
                    'permissions' => [
                        ['key' => 'payroll:overtime:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:overtime:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:overtime:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:overtime:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'payroll',
                    'title' => 'Payroll',
                    'permissions' => [
                        ['key' => 'payroll:payroll:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:payroll:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:payroll:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:payroll:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'salary',
                    'title' => 'Salary',
                    'permissions' => [
                        ['key' => 'payroll:salary:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'payroll:salary:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'payroll:salary:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'payroll:salary:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'prescription' => [
            'id' => 'prescription',
            'title' => 'Prescription',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'prescription',
                    'title' => 'Prescription',
                    'permissions' => [
                        ['key' => 'prescription:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'prescription:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'prescription:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'prescription:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'quote' => [
            'id' => 'quote',
            'title' => 'Quote',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'quote',
                    'title' => 'Quote',
                    'permissions' => [
                        ['key' => 'quote:quote:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'quote:quote:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'quote:quote:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'quote:quote:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'quote:quote:approved', 'action' => 'approved', 'label' => 'Approved'],
                    ],
                ],
            ],
        ],

        'report' => [
            'id' => 'report',
            'title' => 'Report',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'all',
                    'title' => 'All',
                    'permissions' => [
                        ['key' => 'report:all:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'cash-eposit',
                    'title' => 'Cash Eposit',
                    'permissions' => [
                        ['key' => 'report:cash-eposit:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'expense',
                    'title' => 'Expense',
                    'permissions' => [
                        ['key' => 'report:expense:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'income-doctor',
                    'title' => 'Income Doctor',
                    'permissions' => [
                        ['key' => 'report:income-doctor:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'income-service',
                    'title' => 'Income Service',
                    'permissions' => [
                        ['key' => 'report:income-service:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'net-income',
                    'title' => 'Net Income',
                    'permissions' => [
                        ['key' => 'report:net-income:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'other-income',
                    'title' => 'Other Income',
                    'permissions' => [
                        ['key' => 'report:other-income:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'report-excel',
                    'title' => 'Report Excel',
                    'permissions' => [
                        ['key' => 'report:report-excel:export', 'action' => 'export', 'label' => 'Export'],
                    ],
                ],
                [
                    'id' => 'report-pdf',
                    'title' => 'Report Pdf',
                    'permissions' => [
                        ['key' => 'report:report-pdf:export', 'action' => 'export', 'label' => 'Export'],
                    ],
                ],
                [
                    'id' => 'total-income',
                    'title' => 'Total Income',
                    'permissions' => [
                        ['key' => 'report:total-income:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
            ],
        ],

        'role' => [
            'id' => 'role',
            'title' => 'Role',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'role',
                    'title' => 'Role',
                    'permissions' => [
                        ['key' => 'role:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'role:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'role:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'role:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'setting' => [
            'id' => 'setting',
            'title' => 'Setting',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'appointment_setting',
                    'title' => 'Appointment Setting',
                    'permissions' => [
                        ['key' => 'setting:appointment_setting:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:appointment_setting:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:appointment_setting:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'print_setting',
                    'title' => 'Print Setting',
                    'permissions' => [
                        ['key' => 'setting:print_setting:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:print_setting:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'application-form',
                    'title' => 'Application Form',
                    'permissions' => [
                        ['key' => 'setting:application-form:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:application-form:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:application-form:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'dashboard',
                    'title' => 'Dashboard',
                    'permissions' => [
                        ['key' => 'setting:dashboard:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'disease',
                    'title' => 'Disease',
                    'permissions' => [
                        ['key' => 'setting:disease:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:disease:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:disease:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'except-doctor',
                    'title' => 'Except Doctor',
                    'permissions' => [
                        ['key' => 'setting:except-doctor:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:except-doctor:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'expend-category',
                    'title' => 'Expend Category',
                    'permissions' => [
                        ['key' => 'setting:expend-category:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:expend-category:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:expend-category:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'setting:expend-category:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'general',
                    'title' => 'General',
                    'permissions' => [
                        ['key' => 'setting:general:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:general:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:general:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'setting:general:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'currency',
                    'title' => 'Currency',
                    'permissions' => [
                        ['key' => 'setting:currency:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:currency:edit', 'action' => 'edit', 'label' => 'Edit'],
                    ],
                ],
                [
                    'id' => 'income-category',
                    'title' => 'Income Category',
                    'permissions' => [
                        ['key' => 'setting:income-category:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:income-category:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:income-category:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'setting:income-category:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'payment-method',
                    'title' => 'Payment Method',
                    'permissions' => [
                        ['key' => 'setting:payment-method:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:payment-method:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:payment-method:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'setting:payment-method:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'payment_setting',
                    'title' => 'Payment Setting',
                    'permissions' => [
                        ['key' => 'setting:payment_setting:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:payment_setting:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'prefix',
                    'title' => 'Prefix',
                    'permissions' => [
                        ['key' => 'accounting:prefix:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'accounting:prefix:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'accounting:prefix:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'accounting:prefix:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'print',
                    'title' => 'Print',
                    'permissions' => [
                        ['key' => 'setting:print:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:print:view', 'action' => 'view', 'label' => 'View'],
                    ],
                ],
                [
                    'id' => 'service',
                    'title' => 'Service',
                    'permissions' => [
                        ['key' => 'setting:service:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:service:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:service:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'setting:service:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
                [
                    'id' => 'value-list',
                    'title' => 'Value List',
                    'permissions' => [
                        ['key' => 'setting:value-list:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'setting:value-list:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'setting:value-list:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'supplier' => [
            'id' => 'supplier',
            'title' => 'Supplier',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'supplier',
                    'title' => 'Supplier',
                    'permissions' => [
                        ['key' => 'supplier:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'supplier:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'supplier:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'supplier:delete', 'action' => 'delete', 'label' => 'Delete'],
                    ],
                ],
            ],
        ],

        'user' => [
            'id' => 'user',
            'title' => 'User',
            'type' => 'group',
            'menus' => [
                [
                    'id' => 'user',
                    'title' => 'User',
                    'permissions' => [
                        ['key' => 'user:create', 'action' => 'create', 'label' => 'Create'],
                        ['key' => 'user:view', 'action' => 'view', 'label' => 'View'],
                        ['key' => 'user:edit', 'action' => 'edit', 'label' => 'Edit'],
                        ['key' => 'user:delete', 'action' => 'delete', 'label' => 'Delete'],
                        ['key' => 'user:reset-password', 'action' => 'reset-password', 'label' => 'Reset Password'],
                    ],
                ],
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Legacy / Alias Permissions
    |--------------------------------------------------------------------------
    |
    | Kept for backwards compatibility. All application checks now use the
    | canonical names from the groups above, so this list is intentionally
    | empty.
    |
    */

    'aliases' => [],

];
