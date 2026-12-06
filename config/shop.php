<?php

/*
|--------------------------------------------------------------------------
| Storefront settings
|--------------------------------------------------------------------------
|
| Store-level values used by the customer-facing shop. Anything left null
| is simply not displayed — the storefront never invents policies or claims.
|
*/

return [

    'name' => env('SHOP_NAME', 'OM Perfume Online'),

    'currency' => env('SHOP_CURRENCY_SYMBOL', '₱'),

    // Flat shipping fee added to every order (0 = free shipping).
    'shipping_fee' => (float) env('SHOP_SHIPPING_FEE', 0),

    // Orders with a subtotal at or above this amount ship free. Null disables it.
    'free_shipping_threshold' => env('SHOP_FREE_SHIPPING_THRESHOLD') !== null
        ? (float) env('SHOP_FREE_SHIPPING_THRESHOLD')
        : null,

    // Only payment methods the backend actually processes. Key is what is stored on the order.
    'payment_methods' => [
        'COD' => [
            'label' => 'Cash on Delivery',
            'description' => 'Pay in cash when your order arrives.',
            'icon' => 'bi-cash-coin',
        ],
    ],

    // Optional store policies shown on product pages when set.
    'authenticity_note' => env('SHOP_AUTHENTICITY_NOTE'),
    'return_policy' => env('SHOP_RETURN_POLICY'),

    // Optional store contact details shown in the footer and contact page when set.
    'contact' => [
        'email' => env('SHOP_CONTACT_EMAIL'),
        'phone' => env('SHOP_CONTACT_PHONE'),
        'address' => env('SHOP_CONTACT_ADDRESS'),
    ],

    'per_page' => 12,

    // Allowed option values for product attributes.
    'concentrations' => [
        'EDC' => 'Eau de Cologne',
        'EDT' => 'Eau de Toilette',
        'EDP' => 'Eau de Parfum',
        'Parfum' => 'Parfum',
        'Extrait' => 'Extrait de Parfum',
    ],

    'genders' => [
        'women' => 'Women',
        'men' => 'Men',
        'unisex' => 'Unisex',
    ],

    'families' => ['Floral', 'Woody', 'Fresh', 'Oriental', 'Citrus', 'Gourmand', 'Aquatic', 'Fruity', 'Spicy', 'Chypre', 'Fougère', 'Leather', 'Musky', 'Green'],

    'order_statuses' => [
        'pending' => 'Order placed',
        'processed' => 'Processing',
        'shipped' => 'Shipped',
        'delivered' => 'Delivered',
        'completed' => 'Completed',
    ],
];
