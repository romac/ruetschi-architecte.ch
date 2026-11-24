<?php

declare(strict_types=1);

namespace App\Aspect;

use App\Content\Catalogue;
use App\Presentation\Page;
use Go\Aop\Aspect;
use Go\Aop\Intercept\MethodInvocation;
use Go\Lang\Attribute\Around;

final class NavigationAspect implements Aspect
{
    public function __construct(private readonly Catalogue $catalogue) {}

    #[Around('@execution(App\Presentation\WithNavigation)')]
    public function populateMenu(MethodInvocation $action): ?Page
    {
        $page = $action->proceed();

        return $page?->withNavigation($this->catalogue->navigation());
    }
}
