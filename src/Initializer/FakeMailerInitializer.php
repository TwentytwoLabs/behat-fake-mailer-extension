<?php

declare(strict_types=1);

namespace TwentytwoLabs\BehatFakeMailerExtension\Initializer;

use Behat\Behat\Context\Context;
use Behat\Behat\Context\Initializer\ContextInitializer;
use TwentytwoLabs\BehatFakeMailerExtension\Client\ClientInterface;
use TwentytwoLabs\BehatFakeMailerExtension\Context\FakeMailerContext;

final class FakeMailerInitializer implements ContextInitializer
{
    /**
     * @var ClientInterface[]
     */
    private array $clients = [];

    /**
     * @param ClientInterface[] $clients
     */
    public function __construct(array $clients)
    {
        $this->clients = $clients;
    }

    public function initializeContext(Context $context): void
    {
        if ($context instanceof FakeMailerContext) {
            $context
                ->setClients($this->clients)
            ;
        }
    }
}
