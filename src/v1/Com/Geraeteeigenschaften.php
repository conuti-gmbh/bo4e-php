<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\Geraetetyp;
use Conuti\BO4E\v1\Enum\Geraetemerkmal;
use Conuti\BO4E\v1\Enum\Volumenerfassung;

class Geraeteeigenschaften
{
    public function __construct(
        readonly ?Geraetetyp $geraetetyp = null,
        readonly ?Geraetemerkmal $geraetemerkmal = null,
        readonly ?Volumenerfassung $volumenerfassung = null,
        readonly ?string $serialnummer = null,
        /** @var string[] */
        readonly array $serialnummern = [],
        readonly ?string $herstellungsdatum = null,
        readonly ?string $baujahr = null,
        readonly ?string $eichungBis = null,
        readonly ?float $faktor = null,
        readonly ?string $firmwareVersion = null,
        readonly ?string $herstellerTypbezeichnung = null,
        readonly ?string $simKartenNummer = null,
        readonly ?string $modemKennungIMSI = null,
        readonly ?string $tkProvider = null,
        readonly ?string $ipVersion = null,
    ) {
    }
}
