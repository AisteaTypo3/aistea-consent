<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Domain\Model;

use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

class Settings extends AbstractEntity
{
    protected string $title = '';

    protected string $siteIdentifier = '';

    protected bool $isEnabled = false;

    /**
     * @var ObjectStorage<ServiceActivation>
     */
    protected ObjectStorage $serviceActivations;

    public function __construct()
    {
        $this->serviceActivations = new ObjectStorage();
    }
}
