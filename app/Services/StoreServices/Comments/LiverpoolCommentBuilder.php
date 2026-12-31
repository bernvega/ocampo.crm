<?php

namespace App\Services\StoreServices\Comments;

use App\Services\StoreServices\Comments\BaseCommentBuilder;

class LiverpoolCommentBuilder extends BaseCommentBuilder
{

    protected function getNotCommonFields($account): array
    {
        return [

            'CUENTA' => $account->CUENTA

        ];
    }

}