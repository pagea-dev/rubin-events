<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

// For TYPO3 v12, which has no site sets
ExtensionManagementUtility::addStaticFile('rubin_events', 'Configuration/TypoScript', 'Rubin Events');
