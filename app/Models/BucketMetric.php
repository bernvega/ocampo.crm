<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BucketMetric extends Model
{
    protected $table = 'bucket_metrics';
    protected $fillable = ['bucket', 'accounts', 'current_balance'];
}
