<?php

namespace App\Services\StoreServices\Comments;

use App\Services\StoreServices\Comments\BaseCommentBuilder;

class BradescardCommentBuilder extends BaseCommentBuilder
{

    protected function getNotCommonFields($account): array
    {
        return [

            'TARJETA' => $account->TARJETA

        ];
    }

}