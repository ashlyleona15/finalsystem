<?php

return [
    // Application information
    'app_name' => 'Kiosk Application website',
    'app_url' => 'http://' . $_SERVER['HTTP_HOST'] . '/finalsystem/public',

    // default Login  for admin and staff
    'default_controller' => 'Auth',
    'default_method' => 'login',

    // session settings
    'session_name' => 'fs_session',

    // Pagination settings
    'items_per_page' => 10,
];