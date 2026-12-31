<?php

namespace App\Services\Pbx;

use App\Contracts\PbxBlacklistGateway;
use App\Services\VicidialServicesFacade;

class VicidialPbxBlacklistGateway implements PbxBlacklistGateway
{
    public function __construct(
        private readonly VicidialServicesFacade $vicidial
    ) {}

    public function searchPhone(string $phone): array
    {
        return $this->vicidial->searchNumberInCluster($phone);
    }

    public function blockPhone(string $phone): array
    {
        return $this->vicidial->blockPhoneInPbxServer($phone);
    }
}
