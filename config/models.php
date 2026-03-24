<?php

return [
    'text' => [
        'name'        => 'google/flan-t5-base',
        'cache_dir'   => '/opt/models/hub',
        'max_tokens'  => 512,
        'temperature' => 0.7,
    ],

    'image' => [
        'name'       => 'amused/amused-256',
        'cache_dir'  => '/opt/models/hub',
        'resolution' => 256,
        'steps'      => 12,
    ],

    'music' => [
        'name'       => 'facebook/musicgen-small',
        'cache_dir'  => '/opt/models/hub',
        'duration'   => 15,
    ],

    'tts' => [
        'binary'     => '/opt/piper/piper',
        'model'      => '/opt/piper/models/en_US-lessac-medium.onnx',
        'model_json' => '/opt/piper/models/en_US-lessac-medium.onnx.json',
    ],

    'llm' => [
        'name'        => 'Qwen/Qwen2.5-0.5B-Instruct',
        'cache_dir'   => '/opt/models/hub',
        'max_tokens'  => 1024,
        'temperature' => 0.8,
    ],

    'vision' => [
        'classifier' => 'google/efficientnet-b0',
        'vqa'        => 'Salesforce/blip-vqa-base',
        'cache_dir'  => '/opt/models/hub',
    ],
];
