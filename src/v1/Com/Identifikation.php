<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\ArtIdentifikation;
use Conuti\BO4E\v1\Enum\Rollencodetyp;

class Identifikation
{
    public function __construct(
        readonly ?ArtIdentifikation $artIdentifikation = null,
        readonly ?string $code = null,
        readonly ?Rollencodetyp $rollencodetyp = null,
    ) {
    }
}
