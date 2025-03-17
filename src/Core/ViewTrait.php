<?php

namespace App\Core;

trait ViewTrait {
    public function view(string $template, array $data = []): View
    {
        return new View($template, $data);
    }
}
