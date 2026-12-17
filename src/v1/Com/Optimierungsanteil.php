<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\ArtOptimierungsanteil;

class Optimierungsanteil
{
    public function __construct(
        readonly ?ArtOptimierungsanteil $artOptimierungsanteil = null,
    ) {
    }
}
