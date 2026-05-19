<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Aistea Consent',
    'description' => 'Editor-first consent management core for TYPO3',
    'category' => 'plugin',
    'author' => 'Aistea',
    'author_email' => 'info@aistea.me',
    'state' => 'beta',
    'clearCacheOnLoad' => 0,
    'version' => '0.1.0',
    'constraints' => [
        'depends' => [
            'typo3' => '14.0.0-14.99.99',
            'php' => '8.2.0-8.4.99',
        ],
    ],
];
