<?php

namespace App\Services\StoreServices\Telephones;

abstract class BaseTelephoneBuilder
{

    public function buildData(array $data, $account): array
    {

        $common = $data;

        return array_merge(
            $data,
            $this->getNotCommonFields($account)
        );

    }

    abstract protected function getNotCommonFields($account): array;

}