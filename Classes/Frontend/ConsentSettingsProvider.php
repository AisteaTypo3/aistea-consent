<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Frontend;

use Aistea\AisteaConsent\Localization\ConsentLocalization;
use Aistea\AisteaConsent\Registry\ConsentPresetRegistry;
use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\ParameterType;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class ConsentSettingsProvider
{
    /**
     * @return array<string, mixed>|null
     */
    public function getForSite(Site $site, ?SiteLanguage $siteLanguage = null): ?array
    {
        $settingsRow = $this->findSettingsRow($site->getIdentifier(), $siteLanguage);

        if (!is_array($settingsRow)) {
            return null;
        }

        $settingsSourceUid = (int)($settingsRow['_sourceUid'] ?? $settingsRow['uid'] ?? 0);
        if ($settingsSourceUid <= 0) {
            return null;
        }

        $serviceQueryBuilder = $this->getConnectionPool()
            ->getQueryBuilderForTable('tx_aisteaconsent_domain_model_serviceactivation');

        $serviceRows = $serviceQueryBuilder
            ->select('*')
            ->from('tx_aisteaconsent_domain_model_serviceactivation')
            ->where(
                $serviceQueryBuilder->expr()->eq(
                    'settings',
                    $serviceQueryBuilder->createNamedParameter($settingsSourceUid, ParameterType::INTEGER)
                ),
                $serviceQueryBuilder->expr()->eq('deleted', 0),
                $serviceQueryBuilder->expr()->eq('hidden', 0),
                $serviceQueryBuilder->expr()->eq('is_enabled', 1)
            )
            ->orderBy('sorting')
            ->executeQuery()
            ->fetchAllAssociative();

        $presets = $this->getConsentPresetRegistry()->getPresets();
        $services = [];
        $categories = [
            'necessary' => [
                'key' => 'necessary',
                'title' => 'Necessary',
                'required' => true,
                'services' => [],
            ],
        ];

        foreach ($serviceRows as $serviceRow) {
            $presetKey = (string)($serviceRow['preset_key'] ?? '');
            $preset = $presets[$presetKey] ?? null;
            if ($preset === null) {
                continue;
            }

            $categoryKey = (string)($serviceRow['category_override'] ?: $preset->category);
            if (!isset($categories[$categoryKey])) {
                $categories[$categoryKey] = [
                    'key' => $categoryKey,
                    'title' => $this->resolveCategoryTitle($categoryKey),
                    'required' => false,
                    'services' => [],
                ];
            }

            $service = [
                'key' => $preset->key,
                'title' => trim((string)($serviceRow['custom_title'] ?: $this->getConsentLocalization()->translate($preset->title, $siteLanguage))),
                'description' => trim((string)($serviceRow['custom_description'] ?: $this->getConsentLocalization()->translate($preset->description, $siteLanguage))),
                'privacyUrl' => trim((string)($serviceRow['custom_privacy_url'] ?: $preset->privacyUrl)),
                'category' => $categoryKey,
                'processingMode' => $preset->processingMode,
                'consentScope' => $preset->consentScope,
                'hosts' => $preset->hosts,
                'cookies' => $preset->cookies,
                'runtimeIdentifier' => trim((string)($serviceRow['runtime_identifier'] ?? '')),
                'runtimeUrl' => trim((string)($serviceRow['runtime_url'] ?? '')),
                'runtimeLoader' => $this->resolveRuntimeLoader($preset->key),
                'required' => false,
            ];

            $services[] = $service;
            $categories[$categoryKey]['services'][] = $service;
        }

        return [
            'uid' => (int)$settingsRow['uid'],
            'title' => (string)($settingsRow['title'] ?? ''),
            'bannerTitle' => (string)($settingsRow['banner_title'] ?? ''),
            'bannerText' => (string)($settingsRow['banner_text'] ?? ''),
            'detailText' => (string)($settingsRow['detail_text'] ?? ''),
            'consentVersion' => (string)($settingsRow['consent_version'] ?? ''),
            'showReopenButton' => (bool)($settingsRow['show_reopen_button'] ?? false),
            'theme' => (string)($settingsRow['theme'] ?? 'system'),
            'position' => (string)($settingsRow['position'] ?? 'bottom'),
            'storageMode' => (string)($settingsRow['storage_mode'] ?? 'cookie'),
            'storageKey' => (string)($settingsRow['storage_key'] ?? 'aistea_consent'),
            'repromptDays' => (int)($settingsRow['reprompt_days'] ?? 180),
            'privacyPage' => (int)($settingsRow['privacy_page'] ?? 0),
            'imprintPage' => (int)($settingsRow['imprint_page'] ?? 0),
            'services' => $services,
            'categories' => array_values($categories),
        ];
    }

    private function resolveCategoryTitle(string $categoryKey): string
    {
        return match ($categoryKey) {
            'functional' => 'Functional',
            'analytics' => 'Analytics',
            'external_media' => 'External Media',
            'marketing' => 'Marketing',
            default => 'Necessary',
        };
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findSettingsRow(string $siteIdentifier, ?SiteLanguage $siteLanguage = null): ?array
    {
        $baseRow = $this->findBaseSettingsRow($siteIdentifier);

        if (!is_array($baseRow)) {
            $baseRow = $this->findBaseSettingsRow('');
        }

        if (!is_array($baseRow)) {
            return null;
        }

        $translatedRow = $this->findTranslatedSettingsRow((int)$baseRow['uid'], $siteLanguage);
        if (!is_array($translatedRow)) {
            $baseRow['_sourceUid'] = (int)$baseRow['uid'];
            return $baseRow;
        }

        $translatedRow['_sourceUid'] = (int)$baseRow['uid'];

        return array_replace($baseRow, $translatedRow);
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findBaseSettingsRow(string $siteIdentifier): ?array
    {
        $queryBuilder = $this->getConnectionPool()
            ->getQueryBuilderForTable('tx_aisteaconsent_domain_model_settings');

        $row = $queryBuilder
            ->select('*')
            ->from('tx_aisteaconsent_domain_model_settings')
            ->where(
                $queryBuilder->expr()->eq(
                    'site_identifier',
                    $queryBuilder->createNamedParameter($siteIdentifier)
                ),
                $queryBuilder->expr()->in(
                    'sys_language_uid',
                    $queryBuilder->createNamedParameter([0, -1], ArrayParameterType::INTEGER)
                ),
                $queryBuilder->expr()->eq('deleted', 0),
                $queryBuilder->expr()->eq('hidden', 0),
                $queryBuilder->expr()->eq('is_enabled', 1)
            )
            ->addOrderBy('sys_language_uid', 'DESC')
            ->addOrderBy('sorting')
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchAssociative();

        return is_array($row) ? $row : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function findTranslatedSettingsRow(int $parentUid, ?SiteLanguage $siteLanguage = null): ?array
    {
        $languageId = (int)($siteLanguage?->getLanguageId() ?? 0);
        if ($languageId <= 0) {
            return null;
        }

        $queryBuilder = $this->getConnectionPool()
            ->getQueryBuilderForTable('tx_aisteaconsent_domain_model_settings');

        $row = $queryBuilder
            ->select('*')
            ->from('tx_aisteaconsent_domain_model_settings')
            ->where(
                $queryBuilder->expr()->eq(
                    'l10n_parent',
                    $queryBuilder->createNamedParameter($parentUid, ParameterType::INTEGER)
                ),
                $queryBuilder->expr()->eq(
                    'sys_language_uid',
                    $queryBuilder->createNamedParameter($languageId, ParameterType::INTEGER)
                ),
                $queryBuilder->expr()->eq('deleted', 0),
                $queryBuilder->expr()->eq('hidden', 0),
                $queryBuilder->expr()->eq('is_enabled', 1)
            )
            ->setMaxResults(1)
            ->executeQuery()
            ->fetchAssociative();

        return is_array($row) ? $row : null;
    }

    private function getConnectionPool(): ConnectionPool
    {
        return GeneralUtility::makeInstance(ConnectionPool::class);
    }

    private function getConsentPresetRegistry(): ConsentPresetRegistry
    {
        return GeneralUtility::makeInstance(ConsentPresetRegistry::class);
    }

    private function getConsentLocalization(): ConsentLocalization
    {
        return GeneralUtility::makeInstance(ConsentLocalization::class);
    }

    private function resolveRuntimeLoader(string $presetKey): string
    {
        return match ($presetKey) {
            'matomo' => 'matomo',
            'ga4' => 'ga4',
            'gtm' => 'gtm',
            default => '',
        };
    }
}
