<?php
return [
    'Authentication' => [
        'default' => [
            'identifier' => [
                'class' => 'Authentication.Password',
                'fields' => [
                    'username' => 'username',
                    'password' => 'password',
                ]
            ],
            'authenticator' => [
                'Authentication.Session',
                'Authentication.Form' => [
                    'fields' => [
                        'username' => 'username',
                        'password' => 'password',
                    ],
                    'loginUrl' => '/users/login'
                ],
            ],
        ],
    ],
];

?>