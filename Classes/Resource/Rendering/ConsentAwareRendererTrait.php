<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Resource\Rendering;

use Aistea\AisteaConsent\Localization\ConsentLocalization;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;

trait ConsentAwareRendererTrait
{
    /**
     * @param array<string, string|int|bool> $attributes
     */
    protected function buildConsentMarkup(string $serviceKey, string $serviceTitle, string $src, array $attributes): string
    {
        $translations = $this->getConsentLocalization()->getFrontendLabels($this->resolveSiteLanguage());
        $placeholderLabel = htmlspecialchars($translations['placeholderLabel'], ENT_QUOTES | ENT_HTML5);
        $placeholderText = htmlspecialchars(sprintf($translations['placeholderText'], $serviceTitle), ENT_QUOTES | ENT_HTML5);
        $buttonLabel = htmlspecialchars($translations['placeholderButton'], ENT_QUOTES | ENT_HTML5);
        $escapedServiceTitle = htmlspecialchars($serviceTitle, ENT_QUOTES | ENT_HTML5);
        $escapedServiceKey = htmlspecialchars($serviceKey, ENT_QUOTES | ENT_HTML5);
        $placeholderStyle = $this->buildPlaceholderStyle($attributes);

        unset($attributes['src']);
        $attributes['data-consent-service'] = $serviceKey;
        $attributes['data-consent-src'] = $src;
        $attributes['data-consent-blocked'] = '1';
        $attributes['hidden'] = true;
        $attributes['loading'] ??= 'lazy';
        $iframeAttributes = $this->implodeConsentAttributes($attributes);

        return sprintf(
            '<div class="ac-consent-embed ac-consent-embed--%1$s">'
            . '<div class="ac-consent-embed__placeholder" data-consent-service="%1$s" data-consent-placeholder-for="%1$s"%7$s>'
            . '<span class="ac-consent-embed__eyebrow">%2$s</span>'
            . '<strong>%3$s</strong>'
            . '<p>%4$s</p>'
            . '<button type="button" class="ac-consent__button ac-consent__button--primary" data-ac-open-consent="%1$s">%5$s</button>'
            . '</div>'
            . '<iframe %6$s></iframe>'
            . '</div>',
            $escapedServiceKey,
            $placeholderLabel,
            $escapedServiceTitle,
            $placeholderText,
            $buttonLabel,
            $iframeAttributes,
            $placeholderStyle
        );
    }

    /**
     * @param array<string, string|int|bool> $attributes
     */
    private function implodeConsentAttributes(array $attributes): string
    {
        $attributeList = [];
        foreach ($attributes as $name => $value) {
            $name = preg_replace('/[^\p{L}0-9_.-]/u', '', $name);
            if ($name === '' || $value === false || $value === null) {
                continue;
            }
            if ($value === true) {
                $attributeList[] = $name;
                continue;
            }
            $attributeList[] = $name . '="' . htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5) . '"';
        }

        return implode(' ', $attributeList);
    }

    /**
     * @param array<string, string|int|bool> $attributes
     */
    private function buildPlaceholderStyle(array $attributes): string
    {
        $width = isset($attributes['width']) && (int)$attributes['width'] > 0 ? (int)$attributes['width'] : 0;
        $height = isset($attributes['height']) && (int)$attributes['height'] > 0 ? (int)$attributes['height'] : 0;

        if ($width <= 0 || $height <= 0) {
            return '';
        }

        return sprintf(
            ' style="max-width:%dpx;aspect-ratio:%d / %d;"',
            $width,
            $width,
            $height
        );
    }

    private function resolveSiteLanguage(): ?SiteLanguage
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if ($request instanceof ServerRequestInterface) {
            $language = $request->getAttribute('language');
            if ($language instanceof SiteLanguage) {
                return $language;
            }

            $site = $request->getAttribute('site');
            if ($site instanceof Site) {
                return $site->getDefaultLanguage();
            }
        }

        return null;
    }

    private function getConsentLocalization(): ConsentLocalization
    {
        return GeneralUtility::makeInstance(ConsentLocalization::class);
    }
}
