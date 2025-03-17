<?php

namespace App\Core;

class View
{
    public function __construct(public string $template, public array $data = [])
    {
    }

    public function render(\Twig\Environment $twig): string
    {
        return $twig->render($this->template, $this->data);
    }
}

