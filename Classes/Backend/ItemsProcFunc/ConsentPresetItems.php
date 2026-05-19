<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Backend\ItemsProcFunc;

use Aistea\AisteaConsent\Registry\ConsentPresetRegistry;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class ConsentPresetItems
{
    /**
     * @param array<string, mixed> $config
     */
    public function __invoke(array &$config): void
    {
        $consentPresetRegistry = GeneralUtility::makeInstance(ConsentPresetRegistry::class);
        $languageService = GeneralUtility::makeInstance(LanguageServiceFactory::class)->createForBackendUser();

        foreach ($consentPresetRegistry->getPresets() as $preset) {
            $config['items'][] = [
                'label' => ($languageService->sL($preset->title) ?: $preset->title) . ' [' . $preset->category . ']',
                'value' => $preset->key,
            ];
        }
    }
}
