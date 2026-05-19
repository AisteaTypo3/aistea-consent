<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Backend\ItemsProcFunc;

use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class SiteIdentifierItems
{
    /**
     * @param array<string, mixed> $config
     */
    public function __invoke(array &$config): void
    {
        $siteFinder = GeneralUtility::makeInstance(SiteFinder::class);

        foreach ($siteFinder->getAllSites() as $site) {
            $config['items'][] = [
                'label' => $site->getIdentifier(),
                'value' => $site->getIdentifier(),
            ];
        }
    }
}
