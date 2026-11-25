<?php

return [

    /*
    | Koordinat restoran BEN'S FRY (titik tengah geofence).
    */
    'restaurant_latitude' => (float) env('RESTAURANT_LATITUDE', 0),
    'restaurant_longitude' => (float) env('RESTAURANT_LONGITUDE', 0),

    /*
    | Jarak maksimum (meter) dari restoran untuk Clock In / Clock Out.
    */
    'allowed_radius_meters' => (int) env('ATTENDANCE_RADIUS_METERS', 100),

    /*
    | Ketepatan GPS paling lemah (meter) yang masih diterima.
    | Lokasi yang lebih kabur daripada ini akan ditolak.
    */
    'max_accuracy_meters' => (int) env('ATTENDANCE_MAX_ACCURACY_METERS', 100),

];