<?php

declare(strict_types=1);

namespace App\Http;

use App\Presentation\Page;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Throwable;
use Twig\Environment;

final readonly class Application
{
    public function __construct(private Router $router, private Environment $twig, private bool $debug) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        try {
            $page = $this->router->dispatch($request);
            return $this->render($page, $request);
        } catch (Throwable $error) {
            error_log((string) $error);
            $page = new Page('error.twig', [
                'title' => 'Erreur interne!',
                'details' => $this->debug ? (string) $error : null,
            ], 'accueil', 500);
            return $this->render($page, $request);
        }
    }

    private function render(Page $page, ServerRequestInterface $request): ResponseInterface
    {
        $body = $this->twig->render($page->template, [
            'page' => $page->data,
            'menu' => ['active' => $page->section] + $page->navigation,
            'base_url' => '//' . ($request->getServerParams()['HTTP_HOST'] ?? $request->getUri()->getAuthority()),
        ]);

        return new Response($page->status, ['Content-Type' => 'text/html; charset=UTF-8'],
            $request->getMethod() === 'HEAD' ? '' : $body);
    }
}
