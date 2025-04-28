<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [
        
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'permissions' => [
                'file' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
                'dir' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
            ],
        ],

        'imagenes' => [
            'driver' => 'local',
            'root' => storage_path('app/public/imagenes'),
            'permissions' => [
                'file' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
                'dir' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
            ],
        ],

        'documentos' => [
            'driver' => 'local',
            'root' => storage_path('app/public/documentos'),
            'permissions' => [
                'file' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
                'dir' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
            ],
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'permissions' => [
                'file' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
                'dir' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
            ],
        ],

        's3' => [ 
            'driver' => 's3',
            'key' => 'AKIAXU5MOV4ZMOCFZSXP',
            'secret' => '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',
            'region' => 'us-east-2',
            'bucket' => 'ventanarfiles',
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false)
        ],

        'Cotizacion' => [
            'driver' => 'local',
            'root' => storage_path('app/cotizacion'),
            'visibility' => 'public',
            'permissions' => [
                'file' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
                'dir' => [
                    'public' => 0777,
                    'private' => 0777,
                ],
            ],
        ],

        'nas' => [
            'driver' => 'sftp',
            // 'host' => 'sodeker.ddns.net',
            'host' => 'sodeker.online',
            'username' => env('FTP_USERNAME'),
            'password' => env('FTP_PASSWORD'),
            'root' => '/Skala/',
            'port' => 22,
            'passive' => true,
            'ssl' => true,
            'timeout' => 30,
        ],

        'nasServer' => [
            'driver' => 'sftp',
            'host' => env('SFTP_HOST'),
            'username' => env('SFTP_USER'),
            'password' => env('SFTP_PASS'),
            'root' => env('SFTP_ROOT'),
            'port' => 22,
            'passive' => true,
            'ssl' => true,
            'timeout' => 30,
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    // 'links' => [
    //     public_path('storage') => storage_path('app/public'),
    // ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
        public_path('images') => storage_path('app/images'),
    ],

];
