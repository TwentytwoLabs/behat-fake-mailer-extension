<?php

declare(strict_types=1);

namespace TwentytwoLabs\BehatFakeMailerExtension\Context;

use Behat\Behat\Context\Context;
use TwentytwoLabs\BehatFakeMailerExtension\Client\ClientInterface;
use TwentytwoLabs\BehatFakeMailerExtension\Service\SpecificationService;

final class FakeMailerContext implements Context
{
    /** @var ClientInterface[] */
    private array $clients = [];

    public function getClient(string $name): ClientInterface
    {
        if (empty($this->clients[$name])) {
            throw new \InvalidArgumentException(sprintf('Client "%s" does not exist.', $name));
        }

        return $this->clients[$name];
    }

    /**
     * @param ClientInterface[] $clients
     */
    public function setClients(array $clients): self
    {
        $this->clients = $clients;

        return $this;
    }

    /**
     * @Given /^my inbox is empty$/
     */
    public function myInboxIsEmpty(): void
    {
        foreach ($this->clients as $client) {
            $client->purgeMessages();
        }
    }

    /**
     * @phpcs:disable
     *
     * @Then /^I should see (?P<count>[\d]*) email(?:s)?$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? to "(?P<recipient>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? to "(?P<recipient>[^"]*)" with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)" with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport to "(?P<recipient>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport to "(?P<recipient>[^"]*)" with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)" with body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     * @Then /^I should see (?P<count>[\d]*) email(?:s)? in "(?P<transport>[^"]*)" transport from "(?P<from>[^"]*)" to "(?P<recipient>[^"]*)" with subject "(?P<subject>[^"]*)" and body "(?P<body>[^"]*)"$/
     */
    public function iShouldSeeEmailWithSubjectAndBodyFromToRecipient(
        int $count,
        string $transport = 'default',
        ?string $from = null,
        ?string $recipient = null,
        ?string $subject = null,
        ?string $body = null,
    ): void {
        $specifications = SpecificationService::get($from, $recipient, $subject, $body);
        $messages = $this->getClient($transport)->findMessages($specifications);
        if (\count($messages) === $count) {
            return;
        }

        throw new \RuntimeException(sprintf('We found %s messages%s%s%s%s', \count($messages), !empty($from) ? sprintf(' from "%s"', $from) : '', !empty($recipient) ? sprintf(' to "%s"', $recipient) : '', !empty($subject) ? sprintf(' with subject "%s"', $subject) : '', !empty($body) ? sprintf(' with body "%s"', $body) : ''));
    }
}
