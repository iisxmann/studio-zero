<?php

return [
    'name'    => 'Studio Zero',
    'version' => '1.0.0',
    'debug'   => false,
    'timezone' => 'UTC',

    'output_dir' => __DIR__ . '/../output',
    'log_dir'    => __DIR__ . '/../logs',

    'python_bin' => '/opt/venv/bin/python3',
    'scripts_dir' => __DIR__ . '/../scripts',

    'modules' => [
        'website_builder'    => true,
        'music_generator'    => true,
        'audiobook_generator'=> true,
        'bug_finder'         => true,
        'file_converter'     => true,
        'video_converter'    => true,
    ],
];
