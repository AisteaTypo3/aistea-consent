<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Resource\Rendering;

use TYPO3\CMS\Core\Resource\FileInterface;
use TYPO3\CMS\Core\Resource\Rendering\YouTubeRenderer;

final class ConsentAwareYouTubeRenderer extends YouTubeRenderer
{
    use ConsentAwareRendererTrait;

    public function getPriority()
    {
        return 90;
    }

    public function render(FileInterface $file, $width, $height, array $options = [])
    {
        $options = $this->collectOptions($options, $file);
        $src = $this->createYouTubeUrl($options, $file);
        if ($src === '') {
            return '';
        }

        $attributes = $this->collectIframeAttributes($width, $height, $options);

        return $this->buildConsentMarkup('youtube', 'YouTube', $src, $attributes);
    }
}
