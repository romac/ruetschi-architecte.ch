<?php

declare(strict_types=1);

namespace App\Aspect;

use App\Content\Catalogue;
use Go\Core\AspectContainer;
use Go\Core\AspectKernel;

final class SiteKernel extends AspectKernel
{
    protected function configureAop(AspectContainer $container): void
    {
        $container->addLazyService(NavigationAspect::class, static fn (AspectContainer $services) =>
            new NavigationAspect($services->getService(Catalogue::class))
        );
    }
}
