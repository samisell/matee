<?php

return [
    'name' => 'Matee',
    'env' => getenv('APP_ENV'),
    'debug' => getenv('APP_DEBUG') === 'true',
    'url' => getenv('APP_URL'),
];