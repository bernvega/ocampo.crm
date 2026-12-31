<?php

namespace App\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bucket extends Model
{
    protected $table = "buckets";
    protected $fillable=['name','description','database','titular','color','folder','active','verifyed','logo'];
    protected $dateFormat = 'Y-m-d H:i:s';

    protected $casts = [
        'active' => 'boolean',
        'verifyed'  => 'boolean'
    ];

    public function fromDateTime($value)
    {
        return Carbon::parse(parent::fromDateTime($value))->format('Ymd H:i:s');
    }

    public function userAssignments()
    {
        return $this->hasMany(UserBucketAssignment::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'user_bucket_assignments'
        )
            ->withPivot([
                'bucket_user_id',
                'assignment_type',
                'status'
            ])
            ->withTimestamps();
    }

}
