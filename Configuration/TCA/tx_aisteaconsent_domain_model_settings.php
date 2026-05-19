<?php

declare(strict_types=1);

use Aistea\AisteaConsent\Backend\ItemsProcFunc\SiteIdentifierItems;

$languageFile = 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_db.xlf:';

return [
    'ctrl' => [
        'title' => $languageFile . 'settings',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'cruser_id' => 'cruser_id',
        'sortby' => 'sorting',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'searchFields' => 'title,site_identifier,banner_title,consent_version',
        'iconfile' => 'EXT:aistea_consent/Resources/Public/Icons/Extension.svg',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
    ],
    'types' => [
        '1' => [
            'showitem' => '
                --div--;' . $languageFile . 'tabs.general,
                    title, site_identifier, is_enabled,
                --div--;' . $languageFile . 'tabs.banner,
                    banner_title, banner_text, detail_text, privacy_page, imprint_page,
                --div--;' . $languageFile . 'tabs.services,
                    service_activations,
                --div--;' . $languageFile . 'tabs.options,
                    consent_version, show_reopen_button, theme,
                --div--;' . $languageFile . 'tabs.advanced,
                    position, storage_mode, storage_key, reprompt_days,
                --div--;Language,
                    --palette--;;language,
                --div--;Access,
                    --palette--;;hidden, --palette--;;access
            ',
        ],
    ],
    'palettes' => [
        'language' => ['showitem' => 'sys_language_uid, l10n_parent'],
        'hidden' => ['showitem' => 'hidden'],
        'access' => ['showitem' => 'starttime, endtime'],
    ],
    'columns' => [
        'sys_language_uid' => [
            'exclude' => true,
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['', 0],
                ],
                'foreign_table' => 'tx_aisteaconsent_domain_model_settings',
                'foreign_table_where' => 'AND {#tx_aisteaconsent_domain_model_settings}.{#pid}=###CURRENT_PID### AND {#tx_aisteaconsent_domain_model_settings}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'config' => [
                'type' => 'datetime',
                'default' => 0,
                'range' => [
                    'lower' => mktime(0, 0, 0, 1, 1, 2000),
                ],
            ],
        ],
        'title' => [
            'label' => $languageFile . 'field.title',
            'description' => $languageFile . 'field.title.description',
            'config' => [
                'type' => 'input',
                'required' => true,
                'size' => 40,
                'eval' => 'trim',
            ],
        ],
        'site_identifier' => [
            'label' => $languageFile . 'field.siteIdentifier',
            'description' => $languageFile . 'field.siteIdentifier.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'itemsProcFunc' => SiteIdentifierItems::class . '->__invoke',
                'default' => '',
            ],
        ],
        'is_enabled' => [
            'exclude' => true,
            'label' => $languageFile . 'field.isEnabled',
            'description' => $languageFile . 'field.isEnabled.description',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 1,
            ],
        ],
        'banner_title' => [
            'label' => $languageFile . 'field.bannerTitle',
            'description' => $languageFile . 'field.bannerTitle.description',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'eval' => 'trim',
                'placeholder' => 'Privacy settings',
            ],
        ],
        'banner_text' => [
            'label' => $languageFile . 'field.bannerText',
            'description' => $languageFile . 'field.bannerText.description',
            'config' => [
                'type' => 'text',
                'rows' => 4,
                'eval' => 'trim',
            ],
        ],
        'detail_text' => [
            'label' => $languageFile . 'field.detailText',
            'description' => $languageFile . 'field.detailText.description',
            'config' => [
                'type' => 'text',
                'rows' => 8,
                'eval' => 'trim',
            ],
        ],
        'privacy_page' => [
            'label' => $languageFile . 'field.privacyPage',
            'description' => $languageFile . 'field.privacyPage.description',
            'config' => [
                'type' => 'group',
                'allowed' => 'pages',
                'size' => 1,
                'minitems' => 0,
                'maxitems' => 1,
                'suggestOptions' => [
                    'default' => [
                        'searchWholePhrase' => true,
                    ],
                ],
            ],
        ],
        'imprint_page' => [
            'label' => $languageFile . 'field.imprintPage',
            'description' => $languageFile . 'field.imprintPage.description',
            'config' => [
                'type' => 'group',
                'allowed' => 'pages',
                'size' => 1,
                'minitems' => 0,
                'maxitems' => 1,
            ],
        ],
        'consent_version' => [
            'label' => $languageFile . 'field.consentVersion',
            'description' => $languageFile . 'field.consentVersion.description',
            'config' => [
                'type' => 'input',
                'size' => 20,
                'eval' => 'trim',
                'default' => '2026-05-17',
                'placeholder' => '2026-05-17',
            ],
        ],
        'show_reopen_button' => [
            'exclude' => true,
            'label' => $languageFile . 'field.showReopenButton',
            'description' => $languageFile . 'field.showReopenButton.description',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 1,
            ],
        ],
        'theme' => [
            'exclude' => true,
            'label' => $languageFile . 'field.theme',
            'description' => $languageFile . 'field.theme.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $languageFile . 'field.theme.system', 'value' => 'system'],
                    ['label' => $languageFile . 'field.theme.light', 'value' => 'light'],
                    ['label' => $languageFile . 'field.theme.dark', 'value' => 'dark'],
                ],
                'default' => 'system',
            ],
        ],
        'position' => [
            'exclude' => true,
            'label' => $languageFile . 'field.position',
            'description' => $languageFile . 'field.position.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $languageFile . 'field.position.bottom', 'value' => 'bottom'],
                    ['label' => $languageFile . 'field.position.bottomLeft', 'value' => 'bottom-left'],
                    ['label' => $languageFile . 'field.position.bottomRight', 'value' => 'bottom-right'],
                    ['label' => $languageFile . 'field.position.center', 'value' => 'center'],
                ],
                'default' => 'bottom',
            ],
        ],
        'storage_mode' => [
            'exclude' => true,
            'label' => $languageFile . 'field.storageMode',
            'description' => $languageFile . 'field.storageMode.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $languageFile . 'field.storageMode.cookie', 'value' => 'cookie'],
                    ['label' => $languageFile . 'field.storageMode.localStorage', 'value' => 'local_storage'],
                ],
                'default' => 'cookie',
            ],
        ],
        'storage_key' => [
            'exclude' => true,
            'label' => $languageFile . 'field.storageKey',
            'description' => $languageFile . 'field.storageKey.description',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
                'default' => 'aistea_consent',
            ],
        ],
        'reprompt_days' => [
            'exclude' => true,
            'label' => $languageFile . 'field.repromptDays',
            'description' => $languageFile . 'field.repromptDays.description',
            'config' => [
                'type' => 'number',
                'format' => 'integer',
                'default' => 180,
                'range' => [
                    'lower' => 1,
                    'upper' => 3650,
                ],
            ],
        ],
        'enable_logging' => [
            'exclude' => true,
            'label' => $languageFile . 'field.enableLogging',
            'description' => $languageFile . 'field.enableLogging.description',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
            ],
        ],
        'service_activations' => [
            'label' => $languageFile . 'field.serviceActivations',
            'description' => $languageFile . 'field.serviceActivations.description',
            'config' => [
                'type' => 'inline',
                'foreign_table' => 'tx_aisteaconsent_domain_model_serviceactivation',
                'foreign_field' => 'settings',
                'appearance' => [
                    'collapseAll' => false,
                    'expandSingle' => true,
                    'useSortable' => true,
                    'newRecordLinkAddTitle' => true,
                    'showSynchronizationLink' => false,
                    'showPossibleLocalizationRecords' => false,
                    'showRemovedLocalizationRecords' => false,
                ],
                'behaviour' => [
                    'allowLanguageSynchronization' => true,
                ],
            ],
        ],
    ],
];
