<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\Lokationstyp;
use Conuti\BO4E\v1\Enum\Rollencodetyp;
use DateTime;

class BilanzierungsmengeLokationsdaten
{
    public function __construct(
        readonly ?string $lokationsId = null,
        readonly ?Lokationstyp $lokationsTyp = null,
        readonly ?Rollencodetyp $rollencodetyp = null,
        readonly ?DateTime $startdatum = null,
        readonly ?DateTime $enddatum = null,
        /** @var ?BilanzierungsmengeMengendaten[] */
        readonly ?array $mengendaten = null,
    ) {
    }
}
