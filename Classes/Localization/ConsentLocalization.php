<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Localization;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class ConsentLocalization
{
    private const FRONTEND_FILE = 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:';

    public function translate(string $label, ?SiteLanguage $siteLanguage = null): string
    {
        if (!str_starts_with($label, 'LLL:')) {
            return $label;
        }

        return $this->getLanguageService($siteLanguage)->sL($label) ?: $label;
    }

    /**
     * @return array<string, string>
     */
    public function getFrontendLabels(?SiteLanguage $siteLanguage = null): array
    {
        $prefix = self::FRONTEND_FILE;

        return [
            'eyebrow' => $this->translate($prefix . 'frontend.eyebrow', $siteLanguage),
            'selectionEyebrow' => $this->translate($prefix . 'frontend.selectionEyebrow', $siteLanguage),
            'bannerTitle' => $this->translate($prefix . 'frontend.bannerTitle', $siteLanguage),
            'bannerText' => $this->translate($prefix . 'frontend.bannerText', $siteLanguage),
            'detailText' => $this->translate($prefix . 'frontend.detailText', $siteLanguage),
            'privacyLink' => $this->translate($prefix . 'frontend.privacyLink', $siteLanguage),
            'imprintLink' => $this->translate($prefix . 'frontend.imprintLink', $siteLanguage),
            'acceptAll' => $this->translate($prefix . 'frontend.acceptAll', $siteLanguage),
            'rejectAll' => $this->translate($prefix . 'frontend.rejectAll', $siteLanguage),
            'openPreferences' => $this->translate($prefix . 'frontend.openPreferences', $siteLanguage),
            'saveSelection' => $this->translate($prefix . 'frontend.saveSelection', $siteLanguage),
            'closeLabel' => $this->translate($prefix . 'frontend.closeLabel', $siteLanguage),
            'reopenButton' => $this->translate($prefix . 'frontend.reopenButton', $siteLanguage),
            'alwaysActive' => $this->translate($prefix . 'frontend.alwaysActive', $siteLanguage),
            'optional' => $this->translate($prefix . 'frontend.optional', $siteLanguage),
            'requiredDescription' => $this->translate($prefix . 'frontend.requiredDescription', $siteLanguage),
            'optionalDescription' => $this->translate($prefix . 'frontend.optionalDescription', $siteLanguage),
            'placeholderLabel' => $this->translate($prefix . 'frontend.placeholderLabel', $siteLanguage),
            'placeholderButton' => $this->translate($prefix . 'frontend.placeholderButton', $siteLanguage),
            'placeholderText' => $this->translate($prefix . 'frontend.placeholderText', $siteLanguage),
            'categories' => [
                'necessary' => $this->translate($prefix . 'category.necessary', $siteLanguage),
                'functional' => $this->translate($prefix . 'category.functional', $siteLanguage),
                'analytics' => $this->translate($prefix . 'category.analytics', $siteLanguage),
                'external_media' => $this->translate($prefix . 'category.externalMedia', $siteLanguage),
                'marketing' => $this->translate($prefix . 'category.marketing', $siteLanguage),
            ],
        ];
    }

    private function getLanguageService(?SiteLanguage $siteLanguage = null)
    {
        $factory = GeneralUtility::makeInstance(LanguageServiceFactory::class);

        if ($siteLanguage instanceof SiteLanguage) {
            return $factory->createFromSiteLanguage($siteLanguage);
        }

        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if ($request instanceof ServerRequestInterface) {
            $requestLanguage = $request->getAttribute('language');
            if ($requestLanguage instanceof SiteLanguage) {
                return $factory->createFromSiteLanguage($requestLanguage);
            }

            $site = $request->getAttribute('site');
            if ($site instanceof Site) {
                return $factory->createFromSiteLanguage($site->getDefaultLanguage());
            }
        }

        return $factory->create('en');
    }
}
