<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\Gasqualitaet;

class BilanzierungsmengePositionsdaten
{
    public function __construct(
        readonly ?int $positionsnummer = null,
        readonly ?Gasqualitaet $gasqualitaet = null,
        readonly ?Optimierungsanteil $optimierungsanteil = null,
        /** @var ?BilanzierungsmengeLokationsdaten[] */
        readonly ?array $lokationsdaten = null,
        /** @var ?Identifikation[] */
        readonly ?array $identifikation = null,
    ) {
    }
}
