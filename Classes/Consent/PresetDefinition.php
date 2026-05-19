<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Consent;

final readonly class PresetDefinition
{
    /**
     * @param array<int, string> $hosts
     * @param array<int, string> $cookies
     */
    public function __construct(
        public string $key,
        public string $title,
        public string $category,
        public string $description,
        public string $privacyUrl,
        public string $processingMode,
        public string $consentScope,
        public array $hosts = [],
        public array $cookies = [],
        public bool $editorRecommended = true,
    ) {}
}
