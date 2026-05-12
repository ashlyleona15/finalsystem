<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public Routes
    |--------------------------------------------------------------------------
    */

    '/' => 'Public@index',
    '/menu' => 'Public@menu',


    /*
    |--------------------------------------------------------------------------
    | Authentication Routes
    |--------------------------------------------------------------------------
    */

    '/logout' => 'Auth@logout',
    '/auth/authenticate' => 'Auth@authenticate',
    '/auth/register' => 'Auth@register',


    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */

    '/admin/dashboard' => 'Admin@dashboard',

    // Products
    '/admin/products' => 'Admin@products',
    '/admin/products/create' => 'Admin@createProduct',
    '/admin/products/store' => 'Admin@storeProduct',
    '/admin/products/edit/{id}' => 'Admin@editProduct',
    '/admin/products/update/{id}' => 'Admin@updateProduct',
    '/admin/products/delete/{id}' => 'Admin@deleteProduct',

    // Orders
    '/admin/orders' => 'Admin@orders',

    // Staff
    '/admin/staff' => 'Admin@staff',


    /*
    |--------------------------------------------------------------------------
    | Staff Routes
    |--------------------------------------------------------------------------
    */

    '/staff/dashboard' => 'Staff@dashboard',
    '/staff/orders' => 'Staff@orders',
    '/staff/orders/update/{id}' => 'Staff@updateOrderStatus',


    /*
    |--------------------------------------------------------------------------
    | Customer Routes
    |--------------------------------------------------------------------------
    */

    '/customer/dashboard' => 'Customer@dashboard',
    '/customer/orders' => 'Customer@orders',
    '/customer/orders/create' => 'Customer@createOrder',
    '/customer/orders/store' => 'Customer@storeOrder',

];