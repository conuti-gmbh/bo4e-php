<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\Energierichtung;
use Conuti\BO4E\v1\Enum\Mengeneinheit;
use Conuti\BO4E\v1\Enum\Kapazitaetsart;

class NominierungMengendaten
{
    public function __construct(
        readonly ?Energierichtung $energierichtung = null,
        readonly ?Mengeneinheit $einheit = null,
        readonly ?Kapazitaetsart $kapazitaetsart = null,
    ) {
    }
}
