<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormResponse extends Model
{
    protected $fillable = ['form_id', 'answers', 'ip_address'];
    protected $casts = ['answers' => 'array'];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }
}