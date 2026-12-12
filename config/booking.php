<?php

return [
    /*
     * Optional extra email that also receives new booking requests,
     * on top of every admin user. Set BOOKING_ADMIN_EMAIL in .env.
     */
    'admin_email' => env('BOOKING_ADMIN_EMAIL'),
];
