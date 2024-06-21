<?php

return [
    // 'except' => [
    //   '_debugbar.*', '_testing.*', '_ignition.*', 'horizon.*',
    //   'jobs.*', 'docs.*', 'api.*',
    //   'log-viewer.*'
    // ],

    'groups' => [
        'core' => ['core.*'],
        'deep' => ['deep.*'],
        'portal' => [
            'portal.*', 'account.*',
            '*.fetch'
        ],
    ],
    // 'only' => ['account.*'],
];
