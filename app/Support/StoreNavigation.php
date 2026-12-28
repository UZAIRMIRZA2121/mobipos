<?php

namespace App\Support;

/**
 * Single source of truth for the shop sidebar navigation.
 *
 * Both the sidebar (what links a store sees) and the staff "Assign Privileges"
 * screen are built from this catalog, so the privileges offered for a staff
 * member always match exactly the links that the store actually shows.
 *
 * `types` is either the string 'all' (every business type) or an array of the
 * business types the item belongs to (e.g. ['mobile'], ['fast_food']).
 */
class StoreNavigation
{
    public static function catalog(): array
    {
        return [
            ['route' => 'shop.dashboard',             'label' => 'Dashboard',        'group' => 'Main',      'types' => 'all'],
            ['route' => 'shop.reports.index',         'label' => 'Reports',          'group' => 'Main',      'types' => 'all'],

            ['route' => 'shop.pos.index',             'label' => 'POS / Billing',    'group' => 'Sales',     'types' => 'all'],
            ['route' => 'shop.sales.index',           'label' => 'Sales History',    'group' => 'Sales',     'types' => 'all'],
            ['route' => 'shop.installments.index',    'label' => 'Installments',     'group' => 'Sales',     'types' => ['mobile']],
            ['route' => 'shop.commissions',           'label' => 'Staff Commissions','group' => 'Sales',     'types' => ['mobile']],
            ['route' => 'shop.expenses.index',        'label' => 'Expenses',         'group' => 'Sales',     'types' => 'all'],

            ['route' => 'shop.categories.index',      'label' => 'Categories',       'group' => 'Inventory', 'types' => 'all'],
            ['route' => 'shop.variations.index',      'label' => 'Variations',       'group' => 'Inventory', 'types' => ['fast_food']],
            ['route' => 'shop.addons.index',          'label' => 'Add-ons',          'group' => 'Inventory', 'types' => ['fast_food']],
            ['route' => 'shop.products.index',        'label' => 'Products',         'group' => 'Inventory', 'types' => 'all'],
            ['route' => 'shop.purchase_orders.index', 'label' => 'Purchase Orders',  'group' => 'Inventory', 'types' => 'all'],
            ['route' => 'shop.settings.print',        'label' => 'Print Settings',   'group' => 'Inventory', 'types' => 'all'],
            ['route' => 'shop.settings.index',        'label' => 'Store Settings',   'group' => 'Inventory', 'types' => 'all'],

            ['route' => 'shop.customers.index',       'label' => 'Customers',        'group' => 'Contacts',  'types' => 'all'],
            ['route' => 'shop.staff.index',           'label' => 'Staff Management', 'group' => 'Contacts',  'types' => 'all'],

            ['route' => 'shop.profile',               'label' => 'Profile Settings', 'group' => 'Account',   'types' => 'all'],
        ];
    }

    /**
     * The nav items a store of the given business type actually shows.
     * A null type (store with no settings yet) behaves like 'mobile' for the
     * installments link, matching the sidebar's own rule.
     */
    public static function forBusinessType(?string $type): array
    {
        return array_values(array_filter(self::catalog(), function ($item) use ($type) {
            if ($item['types'] === 'all') {
                return true;
            }
            if ($type === null) {
                return in_array('mobile', $item['types'], true);
            }
            return in_array($type, $item['types'], true);
        }));
    }
}
