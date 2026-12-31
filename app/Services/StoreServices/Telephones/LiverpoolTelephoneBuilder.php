<?php

namespace App\Services\StoreServices\Telephones;

use App\Services\StoreServices\Telephones\BaseTelephoneBuilder;

class LiverpoolTelephoneBuilder extends BaseTelephoneBuilder
{

    protected function getNotCommonFields($account): array
    {
        return [
            'CUENTA' => $account->CUENTA,
            'ASIGNACION' => false,
            'STATUS' => '',
            'LADA' => '',
            'EXTENSION' => '',
        ];
    }

}