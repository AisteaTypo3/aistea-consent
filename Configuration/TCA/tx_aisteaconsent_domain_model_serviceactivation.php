<?php

declare(strict_types=1);

use Aistea\AisteaConsent\Backend\ItemsProcFunc\ConsentPresetItems;

$languageFile = 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_db.xlf:';

return [
    'ctrl' => [
        'title' => $languageFile . 'serviceActivation',
        'label' => 'preset_key',
        'label_alt' => 'custom_title',
        'label_alt_force' => true,
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'sortby' => 'sorting',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'searchFields' => 'preset_key,custom_title,custom_description',
        'iconfile' => 'EXT:aistea_consent/Resources/Public/Icons/Extension.svg',
    ],
    'types' => [
        '1' => [
            'showitem' => '
                --div--;' . $languageFile . 'tabs.general,
                    preset_key, is_enabled,
                --div--;' . $languageFile . 'tabs.content,
                    custom_title, custom_description, custom_privacy_url,
                --div--;' . $languageFile . 'tabs.options,
                    runtime_identifier, runtime_url,
                --div--;' . $languageFile . 'tabs.advanced,
                    notes, category_override,
                --div--;Access,
                    hidden
            ',
        ],
    ],
    'columns' => [
        'hidden' => [
            'exclude' => true,
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
            ],
        ],
        'settings' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'preset_key' => [
            'label' => $languageFile . 'field.presetKey',
            'description' => $languageFile . 'field.presetKey.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'itemsProcFunc' => ConsentPresetItems::class . '->__invoke',
                'default' => '',
            ],
        ],
        'is_enabled' => [
            'exclude' => true,
            'label' => $languageFile . 'field.isEnabled',
            'description' => $languageFile . 'field.serviceIsEnabled.description',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 1,
            ],
        ],
        'custom_title' => [
            'label' => $languageFile . 'field.customTitle',
            'description' => $languageFile . 'field.customTitle.description',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
            ],
        ],
        'custom_description' => [
            'label' => $languageFile . 'field.customDescription',
            'description' => $languageFile . 'field.customDescription.description',
            'config' => [
                'type' => 'text',
                'rows' => 4,
                'eval' => 'trim',
            ],
        ],
        'custom_privacy_url' => [
            'label' => $languageFile . 'field.customPrivacyUrl',
            'description' => $languageFile . 'field.customPrivacyUrl.description',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'eval' => 'trim',
                'placeholder' => 'https://example.com/privacy',
            ],
        ],
        'runtime_identifier' => [
            'exclude' => true,
            'label' => $languageFile . 'field.runtimeIdentifier',
            'description' => $languageFile . 'field.runtimeIdentifier.description',
            'config' => [
                'type' => 'input',
                'size' => 40,
                'eval' => 'trim',
                'placeholder' => 'G-XXXXXXXX / 1 / GTM-XXXXXXX',
            ],
        ],
        'runtime_url' => [
            'exclude' => true,
            'label' => $languageFile . 'field.runtimeUrl',
            'description' => $languageFile . 'field.runtimeUrl.description',
            'config' => [
                'type' => 'input',
                'size' => 60,
                'eval' => 'trim',
                'placeholder' => 'https://analytics.example.com/',
            ],
        ],
        'notes' => [
            'exclude' => true,
            'label' => $languageFile . 'field.notes',
            'description' => $languageFile . 'field.notes.description',
            'config' => [
                'type' => 'text',
                'rows' => 4,
                'eval' => 'trim',
            ],
        ],
        'category_override' => [
            'exclude' => true,
            'label' => $languageFile . 'field.categoryOverride',
            'description' => $languageFile . 'field.categoryOverride.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => ''],
                    ['label' => $languageFile . 'category.necessary', 'value' => 'necessary'],
                    ['label' => $languageFile . 'category.functional', 'value' => 'functional'],
                    ['label' => $languageFile . 'category.analytics', 'value' => 'analytics'],
                    ['label' => $languageFile . 'category.externalMedia', 'value' => 'external_media'],
                    ['label' => $languageFile . 'category.marketing', 'value' => 'marketing'],
                ],
                'default' => '',
            ],
        ],
    ],
];
