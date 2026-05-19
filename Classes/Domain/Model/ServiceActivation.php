<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class ServiceActivation extends AbstractEntity
{
    protected string $presetKey = '';

    protected bool $isEnabled = true;

    protected string $runtimeIdentifier = '';

    protected string $runtimeUrl = '';
}
