<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Bo;

use Conuti\BO4E\v1\Enum\BOTyp;
use Conuti\BO4E\v1\Com\Zeitraum;
use Conuti\BO4E\v1\Com\NominierungPositionsdaten;

class Nominierung
{
    public function __construct(
        readonly BOTyp $boTyp = BOTyp::NOMINIERUNG,
        readonly string $versionStruktur = '1',
        readonly ?Zeitraum $gueltigkeitszeitspanne = null,
        /** @var ?NominierungPositionsdaten[] */
        readonly ?array $positionsdaten = null,
    ) {
    }
}
