<?php

namespace App\Twig;

use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AgeCheckExtension extends AbstractExtension
{
    private $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('age_confirmed', [$this, 'isAgeConfirmed']),
        ];
    }

    public function isAgeConfirmed(): bool
    {
        $request = $this->requestStack->getCurrentRequest();
        return $request->cookies->get('age_confirmed') === 'true';
    }
}