<?php

declare(strict_types=1);

namespace App\Presentation;

final readonly class Page
{
    public function __construct(
        public string $template,
        public array $data,
        public string $section,
        public int $status = 200,
        public array $navigation = [],
    ) {}

    public function withNavigation(array $navigation): self
    {
        return new self($this->template, $this->data, $this->section, $this->status, $navigation);
    }
}
