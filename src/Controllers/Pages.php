<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Content\Catalogue;
use App\Content\Portfolio;
use App\Presentation\Page;
use App\Presentation\WithNavigation;

final class Pages
{
    public function __construct(private readonly Catalogue $catalogue) {}

    #[WithNavigation]
    public function overview(?Portfolio $portfolio = null): ?Page
    {
        $section = $portfolio?->value ?? 'accueil';
        $data = $this->catalogue->page($section);

        return $data === null ? null : new Page('page.twig', $data, $section);
    }

    #[WithNavigation]
    public function project(Portfolio $portfolio, string $slug): ?Page
    {
        $data = $this->catalogue->project($portfolio, $slug);

        return $data === null ? null : new Page('project.twig', $data, $portfolio->value);
    }

    #[WithNavigation]
    public function links(): Page
    {
        return new Page('links.twig', ['title' => 'liens', 'data' => $this->catalogue->links()], 'liens');
    }

    #[WithNavigation]
    public function notFound(string $target): Page
    {
        return new Page('not-found.twig', ['title' => 'Page non trouvée!', 'target' => $target], 'accueil', 404);
    }
}
