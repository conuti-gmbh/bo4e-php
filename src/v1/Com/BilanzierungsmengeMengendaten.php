<?php

declare(strict_types=1);

namespace Conuti\BO4E\v1\Com;

use Conuti\BO4E\v1\Enum\Energierichtung;
use Conuti\BO4E\v1\Enum\Mengenspezifikation;
use Conuti\BO4E\v1\Enum\Mengeneinheit;
use Conuti\BO4E\v1\Enum\Zeitreihentyp;
use Conuti\BO4E\v1\Enum\Messwertstatus;
use Conuti\BO4E\v1\Enum\Bilanzierungsmethode;
use DateTime;

class BilanzierungsmengeMengendaten
{
    public function __construct(
        readonly ?Energierichtung $energierichtung = null,
        readonly ?Mengenspezifikation $mengenspezifikation = null,
        readonly ?Mengeneinheit $einheit = null,
        readonly ?Zeitreihentyp $zeitreihentyp = null,
        readonly ?Messwertstatus $messwertstatus = null,
        readonly ?bool $tagesband = null,
        readonly ?Bilanzierungsmethode $bilanzierungsmethode = null,
        readonly ?DateTime $startdatum = null,
        readonly ?DateTime $enddatum = null,
    ) {
    }
}
