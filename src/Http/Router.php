<?php

declare(strict_types=1);

namespace App\Http;

use App\Content\Portfolio;
use App\Controllers\Pages;
use App\Presentation\Page;
use Psr\Http\Message\ServerRequestInterface;

final readonly class Router
{
    public function __construct(private Pages $pages) {}

    public function dispatch(ServerRequestInterface $request): Page
    {
        if (in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            $segments = preg_split('~/+~', $request->getUri()->getPath(), flags: PREG_SPLIT_NO_EMPTY);
            $page = $this->matchPage($segments);
            if ($page !== null) {
                return $page;
            }
        }

        return $this->pages->notFound($request->getRequestTarget());
    }

    private function matchPage(array $segments): ?Page
    {
        if ($segments === []) {
            return $this->pages->overview();
        }
        if ($segments === ['liens']) {
            return $this->pages->links();
        }

        $portfolio = Portfolio::tryFrom($segments[0]);
        if ($portfolio === null) {
            return null;
        }

        return match (count($segments)) {
            1 => $this->pages->overview($portfolio),
            2 => $this->pages->project($portfolio, $segments[1]),
            default => null,
        };
    }
}
