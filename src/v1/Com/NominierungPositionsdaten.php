<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\CharakterisierungLieferposition;
use Conuti\BO4E\v1\Enum\Kapazitaetsprodukt;

class NominierungPositionsdaten
{
    public function __construct(
        readonly ?int $positionsnummer = null,
        /** @var ?CharakterisierungLieferposition[] */
        readonly ?array $charakterisierungLieferposition = null,
        /** @var ?Kapazitaetsprodukt[] */
        readonly ?array $kapazitaetsprodukt = null,
        /** @var ?NominierungLokationsdaten[] */
        readonly ?array $lokationsdaten = null,
        /** @var ?Identifikation[] */
        readonly ?array $identifikation = null,
    ) {
    }
}
