<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event',
        'label' => 'title',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'versioningWS' => true,
        'origUid' => 't3_origuid',
        'languageField' => 'sys_language_uid',
        'transOrigPointerField' => 'l10n_parent',
        'transOrigDiffSourceField' => 'l10n_diffsource',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
            'starttime' => 'starttime',
            'endtime' => 'endtime',
        ],
        'typeicon_classes' => [
            'default' => 'ext-rubin-events-plugin',
        ],
    ],
    'types' => [
        [
            'showitem' => '
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
                    event_start, event_end, title, teaser, description, location, map_location, creator, contacts,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:language,
                    --palette--;;language,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
                    hidden,--palette--;;access,
                --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:extended,
            ',
        ],
    ],
    'palettes' => [
        'access' => [
            'showitem' => 'starttime;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:starttime_formlabel,endtime;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:endtime_formlabel',
        ],
        'language' => [
            'showitem' => 'sys_language_uid, l10n_parent',
        ],
    ],
    'columns' => [
        // TYPO3 v13+ adds the following six columns on its own, v12 needs them spelled out
        'sys_language_uid' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.language',
            'config' => [
                'type' => 'language',
            ],
        ],
        'l10n_parent' => [
            'displayCond' => 'FIELD:sys_language_uid:>:0',
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.l18n_parent',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => 0],
                ],
                'foreign_table' => 'tx_rubinevents_domain_model_event',
                'foreign_table_where' => 'AND {#tx_rubinevents_domain_model_event}.{#pid}=###CURRENT_PID### AND {#tx_rubinevents_domain_model_event}.{#sys_language_uid} IN (-1,0)',
                'default' => 0,
            ],
        ],
        'l10n_diffsource' => [
            'config' => [
                'type' => 'passthrough',
                'default' => '',
            ],
        ],
        'hidden' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.enabled',
            'config' => [
                'type' => 'check',
                'renderType' => 'checkboxToggle',
                'default' => 0,
                'items' => [
                    ['label' => '', 'invertStateDisplay' => true],
                ],
            ],
        ],
        'starttime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.starttime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
            ],
        ],
        'endtime' => [
            'exclude' => true,
            'label' => 'LLL:EXT:core/Resources/Private/Language/locallang_general.xlf:LGL.endtime',
            'config' => [
                'type' => 'datetime',
                'default' => 0,
                'range' => [
                    'upper' => mktime(0, 0, 0, 1, 1, 2106),
                ],
            ],
        ],
        'event_start' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.event_start',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.event_start.description',
            'config' => [
                'required' => true,
                'type' => 'datetime',
                'format' => 'datetime',
                'default' => 0,
            ],
        ],
        'event_end' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.event_end',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.event_end.description',
            'config' => [
                'type' => 'datetime',
                'format' => 'datetime',
                'default' => 0,
            ],
        ],
        'title' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.title',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.title.description',
            'config' => [
                'required' => true,
                'type' => 'input',
            ],
        ],
        'teaser' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.teaser',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.teaser.description',
            'config' => [
                'type' => 'text',
            ],
        ],
        'description' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.description',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.description.description',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 7,
            ],
        ],
        'location' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.location',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.location.description',
            'config' => [
                'type' => 'text',
                'cols' => 40,
                'rows' => 3,
            ],
        ],
        'map_location' => [
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.map_location',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.map_location.description',
            'config' => [
                'type' => 'user',
                'renderType' => 'rubinEventsMapPicker',
            ],
        ],
        'contacts' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.contacts',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.contacts.description',
            'config' => [
                'type' => 'group',
                'allowed' => 'fe_users',
                'size' => 5,
                'maxitems' => 99,
                'minitems' => 0,
                'default' => 0,
            ],
        ],
        'creator' => [
            'exclude' => true,
            'label' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.creator',
            'description' => 'LLL:EXT:rubin_events/Resources/Private/Language/locallang_db.xlf:tx_rubinevents_domain_model_event.creator.description',
            'config' => [
                'type' => 'group',
                'allowed' => 'fe_users',
                'size' => 1,
                'maxitems' => 1,
                'minitems' => 0,
                'default' => 0,
            ],
        ],
    ],
];
