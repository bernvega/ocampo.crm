<?php

namespace App\Services\StoreServices\Telephones;

use App\Services\StoreServices\Telephones\BaseTelephoneBuilder;

class BradescardTelephoneBuilder extends BaseTelephoneBuilder
{

    protected function getNotCommonFields($account): array
    {
        return [
            'CLAVE' => 'Tn',
            'ESTATUS' => '',
            'TARJETA' => $account->TARJETA,
            'SMS' => '',
            'FROMREMESA' => false,
        ];
    }

}