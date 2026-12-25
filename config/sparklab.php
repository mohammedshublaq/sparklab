<?php

return [
    'key'           => env('AWS_ACCESS_KEY_ID'),
    'secret'        => env('AWS_SECRET_ACCESS_KEY'),
    'region'        => env('SPARKLAB_REGION', 'eu-north-1'),
    'bucket'        => env('SPARKLAB_BUCKET', 'nyc-taxi-spark-2026-team'),
    'cluster_id'    => env('EMR_CLUSTER_ID'),
    'script'        => env('SPARKLAB_SCRIPT'),
    'max_mb'        => (int) env('SPARKLAB_MAX_MB', 200),
    'site_password' => env('SITE_PASSWORD'),
];