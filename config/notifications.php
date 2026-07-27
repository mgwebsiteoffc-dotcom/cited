<?php

return [
    /*
    | Live delivery requires APP_ENV=production AND the super admin flipping
    | "Delivery mode" to Live. Both gates must open — this is what prevents a
    | half-built template reaching a real customer during development.
    */
    'live'             => false,
    'email_enabled'    => true,
    'whatsapp_enabled' => true,
    'bcc_admin'        => false,
    'support_email'    => null,
];
