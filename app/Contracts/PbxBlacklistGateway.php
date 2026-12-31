<?php

namespace App\Contracts;

interface PbxBlacklistGateway
{
    public function searchPhone(string $phone): array;

    public function blockPhone(string $phone): array;
}
