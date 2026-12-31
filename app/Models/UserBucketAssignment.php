<?php

namespace App\Models;

use App\Models\User;
use App\Models\Bucket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBucketAssignment extends Model
{
    public const TYPE_EXISTING_USER = 1;
    public const TYPE_CREATED_BY_CRM = 2;
    
    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 2;
        

    protected $table = 'user_bucket_assignments';
    protected $fillable = ['user_id','user_id','bucket_user_id','assignment_type ','active'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bucket(): BelongsTo
    {
        return $this->belongsTo(Bucket::class);
    }    

    public function isActive(): bool
    {
        return $this->active;
    }

}
