<?php

defined('TYPO3') or die('Access denied.');

\TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\Rendering\RendererRegistry::class)
    ->registerRendererClass(\Aistea\AisteaConsent\Resource\Rendering\ConsentAwareYouTubeRenderer::class);
\TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance(\TYPO3\CMS\Core\Resource\Rendering\RendererRegistry::class)
    ->registerRendererClass(\Aistea\AisteaConsent\Resource\Rendering\ConsentAwareVimeoRenderer::class);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
    "@import 'EXT:aistea_consent/Configuration/Sets/Consent/setup.typoscript'"
);
