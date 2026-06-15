<?php

// config/github.php

return [
    'api_url'      => env('GITHUB_API_URL', 'https://api.github.com'),
    'token'        => env('GITHUB_TOKEN', ''),
    'default_user' => env('GITHUB_DEFAULT_USER', 'torvalds'),
    'per_page'     => 10,
];
