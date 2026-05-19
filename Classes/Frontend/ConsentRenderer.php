<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Frontend;

use Aistea\AisteaConsent\Localization\ConsentLocalization;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;

final class ConsentRenderer
{
    /**
     * @param array<string, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function render(string $content = '', array $configuration = [], ?ServerRequestInterface $request = null): string
    {
        $contentObjectRenderer = $GLOBALS['TSFE']->cObj ?? GeneralUtility::makeInstance(ContentObjectRenderer::class);

        $site = $this->resolveSite($contentObjectRenderer, $request);
        if (!$site instanceof Site) {
            return '';
        }

        $siteLanguage = $this->resolveSiteLanguage($site, $contentObjectRenderer, $request);

        $provider = GeneralUtility::makeInstance(ConsentSettingsProvider::class);
        $settings = $provider->getForSite($site, $siteLanguage);
        if ($settings === null) {
            return '';
        }

        $settings['privacyUrl'] = $this->resolvePageUrl($contentObjectRenderer, (int)$settings['privacyPage']);
        $settings['imprintUrl'] = $this->resolvePageUrl($contentObjectRenderer, (int)$settings['imprintPage']);
        $settings['translations'] = $this->getConsentLocalization()->getFrontendLabels($siteLanguage);

        return $this->renderMarkup($settings);
    }

    private function resolveSite(ContentObjectRenderer $contentObjectRenderer, ?ServerRequestInterface $request = null): ?Site
    {
        $request ??= method_exists($contentObjectRenderer, 'getRequest')
            ? $contentObjectRenderer->getRequest()
            : ($GLOBALS['TYPO3_REQUEST'] ?? null);

        if ($request instanceof ServerRequestInterface && $request->getAttribute('site') instanceof Site) {
            return $request->getAttribute('site');
        }

        $pageId = (int)($GLOBALS['TSFE']->id ?? 0);
        if ($pageId <= 0) {
            return null;
        }

        try {
            return GeneralUtility::makeInstance(SiteFinder::class)->getSiteByPageId($pageId);
        } catch (\Throwable) {
            return null;
        }
    }

    private function resolvePageUrl(ContentObjectRenderer $contentObjectRenderer, int $pageUid): string
    {
        if ($pageUid <= 0) {
            return '';
        }

        return $contentObjectRenderer->typoLink_URL(['parameter' => (string)$pageUid]);
    }

    /**
     * @param array<string, mixed> $settings
     */
    private function renderMarkup(array $settings): string
    {
        $translations = is_array($settings['translations'] ?? null) ? $settings['translations'] : $this->getConsentLocalization()->getFrontendLabels();
        $configJson = htmlspecialchars((string)json_encode($settings, JSON_THROW_ON_ERROR), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $bannerTitle = trim((string)($settings['bannerTitle'] ?? ''));
        $bannerText = trim((string)($settings['bannerText'] ?? ''));
        $detailText = trim((string)($settings['detailText'] ?? ''));
        $privacyUrl = htmlspecialchars((string)($settings['privacyUrl'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $imprintUrl = htmlspecialchars((string)($settings['imprintUrl'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $theme = htmlspecialchars((string)($settings['theme'] ?? 'system'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $position = htmlspecialchars((string)($settings['position'] ?? 'bottom'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $bannerTitle = htmlspecialchars($bannerTitle !== '' ? $bannerTitle : (string)$translations['bannerTitle'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $bannerText = htmlspecialchars(
            $bannerText !== ''
                ? $bannerText
                : (string)$translations['bannerText'],
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        $detailText = htmlspecialchars(
            $detailText !== ''
                ? $detailText
                : (string)$translations['detailText'],
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $links = '';
        if ($privacyUrl !== '') {
            $links .= '<a href="' . $privacyUrl . '">' . htmlspecialchars((string)$translations['privacyLink'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a>';
        }
        if ($imprintUrl !== '') {
            $links .= '<a href="' . $imprintUrl . '">' . htmlspecialchars((string)$translations['imprintLink'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a>';
        }
        if ($links !== '') {
            $links = '<div class="ac-consent__links">' . $links . '</div>';
        }

        $categoriesMarkup = '';
        foreach (($settings['categories'] ?? []) as $category) {
            if (!is_array($category)) {
                continue;
            }
            $categoryKey = htmlspecialchars((string)($category['key'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $categoryTitle = htmlspecialchars(
                $this->translateCategoryTitle((string)($category['key'] ?? ''), (string)($category['title'] ?? ''), $translations),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );
            $required = !empty($category['required']);
            $servicesMarkup = '';

            foreach (($category['services'] ?? []) as $service) {
                if (!is_array($service)) {
                    continue;
                }
                $serviceTitle = htmlspecialchars((string)($service['title'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $serviceDescription = htmlspecialchars((string)($service['description'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $servicePrivacyUrl = htmlspecialchars((string)($service['privacyUrl'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $serviceLink = $servicePrivacyUrl !== ''
                    ? '<a href="' . $servicePrivacyUrl . '" target="_blank" rel="noopener">' . htmlspecialchars((string)$translations['privacyLink'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a>'
                    : '';

                $servicesMarkup .= '<li><strong>' . $serviceTitle . '</strong><p>' . $serviceDescription . '</p>' . $serviceLink . '</li>';
            }

            if ($servicesMarkup !== '') {
                $servicesMarkup = '<ul class="ac-consent__service-list">' . $servicesMarkup . '</ul>';
            }

            $requiredBadge = $required
                ? '<span class="ac-consent__category-badge ac-consent__category-badge--required">' . htmlspecialchars((string)$translations['alwaysActive'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>'
                : '<span class="ac-consent__category-badge">' . htmlspecialchars((string)$translations['optional'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>';
            $requiredText = $required
                ? '<p>' . htmlspecialchars((string)$translations['requiredDescription'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>'
                : '<p>' . htmlspecialchars((string)$translations['optionalDescription'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
            $checked = $required ? ' checked' : '';
            $disabled = $required ? ' disabled' : '';

            $categoriesMarkup .= '
                <article class="ac-consent__category">
                    <header class="ac-consent__category-header">
                        <div class="ac-consent__category-copy">
                            ' . $requiredBadge . '
                            <h3>' . $categoryTitle . '</h3>
                            ' . $requiredText . '
                        </div>
                        <label class="ac-consent__toggle">
                            <input type="checkbox" data-ac-category="' . $categoryKey . '"' . $checked . $disabled . ' />
                            <span></span>
                        </label>
                    </header>
                    ' . $servicesMarkup . '
                </article>';
        }

        $reopenButton = !empty($settings['showReopenButton'])
            ? '<button type="button" class="ac-consent__reopen" data-ac-action="reopen" hidden><span class="ac-consent__reopen-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3a9 9 0 0 0-9 9c0 4.97 4.03 9 9 9 2.24 0 4.29-.82 5.86-2.18l-1.43-1.4A6.96 6.96 0 0 1 12 19a7 7 0 1 1 6.32-4H15v2h7V10h-2v3.1A8.97 8.97 0 0 0 12 3Z" fill="currentColor"/></svg></span><span>' . htmlspecialchars((string)$translations['reopenButton'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span></button>'
            : '';

        return '
            <div class="ac-consent ac-consent--theme-' . $theme . ' ac-consent--position-' . $position . ' js-aisteaconsent" data-consent-config="' . $configJson . '">
                <div class="ac-consent__backdrop" data-ac-backdrop hidden></div>
                <section class="ac-consent__banner" data-ac-banner hidden>
                    <div class="ac-consent__banner-copy">
                        <div class="ac-consent__eyebrow">' . htmlspecialchars((string)$translations['eyebrow'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>
                        <h2>' . $bannerTitle . '</h2>
                        <p>' . $bannerText . '</p>
                        ' . $links . '
                    </div>
                    <div class="ac-consent__actions">
                        <button type="button" class="ac-consent__button ac-consent__button--primary" data-ac-action="accept-all">' . htmlspecialchars((string)$translations['acceptAll'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>
                        <button type="button" class="ac-consent__button" data-ac-action="reject-all">' . htmlspecialchars((string)$translations['rejectAll'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>
                        <button type="button" class="ac-consent__button ac-consent__button--ghost" data-ac-action="open-preferences">' . htmlspecialchars((string)$translations['openPreferences'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>
                    </div>
                </section>
                <section class="ac-consent__modal" data-ac-modal hidden>
                    <div class="ac-consent__modal-card" role="dialog" aria-modal="true" aria-labelledby="ac-consent-title">
                        <div class="ac-consent__modal-header">
                            <div>
                                <div class="ac-consent__eyebrow">' . htmlspecialchars((string)$translations['selectionEyebrow'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>
                                <h2 id="ac-consent-title">' . $bannerTitle . '</h2>
                                <p>' . $detailText . '</p>
                            </div>
                            <button type="button" class="ac-consent__icon-button" data-ac-action="close-preferences" aria-label="' . htmlspecialchars((string)$translations['closeLabel'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"><span>&times;</span></button>
                        </div>
                        <div class="ac-consent__category-list">' . $categoriesMarkup . '</div>
                        <div class="ac-consent__modal-actions">
                            <button type="button" class="ac-consent__button ac-consent__button--ghost" data-ac-action="reject-all">' . htmlspecialchars((string)$translations['rejectAll'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>
                            <button type="button" class="ac-consent__button" data-ac-action="save-preferences">' . htmlspecialchars((string)$translations['saveSelection'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>
                            <button type="button" class="ac-consent__button ac-consent__button--primary" data-ac-action="accept-all">' . htmlspecialchars((string)$translations['acceptAll'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button>
                        </div>
                    </div>
                </section>
                ' . $reopenButton . '
            </div>';
    }

    private function resolveSiteLanguage(
        Site $site,
        ContentObjectRenderer $contentObjectRenderer,
        ?ServerRequestInterface $request = null
    ): SiteLanguage
    {
        $request ??= method_exists($contentObjectRenderer, 'getRequest')
            ? $contentObjectRenderer->getRequest()
            : ($GLOBALS['TYPO3_REQUEST'] ?? null);

        $language = $request?->getAttribute('language');

        if ($language instanceof SiteLanguage) {
            return $language;
        }

        $globalRequest = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if ($globalRequest instanceof ServerRequestInterface) {
            $language = $globalRequest->getAttribute('language');
            if ($language instanceof SiteLanguage) {
                return $language;
            }
        }

        return $site->getDefaultLanguage();
    }

    private function translateCategoryTitle(string $categoryKey, string $fallbackTitle, array $translations): string
    {
        $translatedTitle = $translations['categories'][$categoryKey] ?? null;

        return is_string($translatedTitle) && $translatedTitle !== '' ? $translatedTitle : trim($fallbackTitle);
    }

    private function getConsentLocalization(): ConsentLocalization
    {
        return GeneralUtility::makeInstance(ConsentLocalization::class);
    }
}
