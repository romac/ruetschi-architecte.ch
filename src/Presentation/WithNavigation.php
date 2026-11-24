<?php

declare(strict_types=1);

namespace App\Presentation;

use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
final class WithNavigation {}
