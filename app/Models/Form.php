<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
        'share_token',
        'questions',
        'settings',
        'notify_email',
        'notify_each_response',
        'notify_daily',
        'notify_weekly',
        'max_responses',
        'end_date',
        'closed_message',
        'whatsapp_number',
        'whatsapp_enabled'
    ];

    protected $casts = [
        'questions' => 'array',
        'settings' => 'array',
        'notify_email' => 'boolean',
        'notify_each_response' => 'boolean',
        'notify_daily' => 'boolean',
        'notify_weekly' => 'boolean',
        'whatsapp_enabled' => 'boolean',
        'end_date' => 'datetime',
    ];

    public function responses()
    {
        return $this->hasMany(FormResponse::class);
    }

    protected static function booted()
    {
        static::creating(function ($form) {
            $form->share_token = \Illuminate\Support\Str::random(25);
            if (!$form->questions) $form->questions = [];
        });
    }
}
