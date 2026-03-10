<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = ['name', 'slug', 'price', 'limit_forms', 'features'];

    protected $casts = [
        'features' => 'array',
    ];

    public function userPlans()
    {
        return $this->hasMany(UserPlan::class);
    }
}