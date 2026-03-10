<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pagamento extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pagamentos';

    protected $fillable = [
        'user_id',
        'payment_id',
        'status',
        'amount',
        'currency',
        'payment_method',
        'data_pagamento',
        'data_gerado',
        'due_date',
        'user_plan_id',
        'external_response',
        'recurrence_id',
        'qr_code',
        'qr_code_base64'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'data_pagamento' => 'datetime',
        'data_gerado' => 'datetime',
        'due_date' => 'datetime',
        'external_response' => 'array',
    ];

    public function getStatusLabelAttribute()
    {
        $map = [
            'pending' => 'Pendente',
            'in_process' => 'Em processamento',
            'approved' => 'Aprovado',
            'paid' => 'Pago',
            'expired' => 'Expirado',
            'active' => 'Ativo',
            'trial' => 'Ativo',
        ];

        return $map[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userPlan()
    {
        return $this->belongsTo(UserPlan::class);
    }
}
