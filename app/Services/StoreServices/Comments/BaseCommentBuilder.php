<?php

namespace App\Services\StoreServices\Comments;

abstract class BaseCommentBuilder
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