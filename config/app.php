<?php
/**
 * Application Configuration
 * Elmwood International School Management System
 */

return [
    'name' => 'Elmwood International School',
    'short_name' => 'EIS',
    'tagline' => 'Nurturing Inquiring Minds, Inspiring Global Citizens',
    'env' => 'development', // 'development' or 'production'
    'debug' => true,
    'url' => '', // Left empty for dynamic auto-detection
    'timezone' => 'Africa/Accra',
    'session_lifetime' => 7200, // 2 hours in seconds
    
    // School Brand Colors
    'colors' => [
        'bg_primary' => '#fafaea',
        'surface'    => '#ffffff',
        'primary'    => '#5d7936',
        'accent'     => '#a3d9f9',
    ],
    
    // Contact Defaults
    'contact' => [
        'phone' => '+256 700 000 000 / +256 780 000 000',
        'email' => 'admissions@elmwoodschool.ac / info@elmwoodschool.ac',
        'address' => 'Plot 14, Acacia Avenue, Kampala, Uganda',
    ],
];
