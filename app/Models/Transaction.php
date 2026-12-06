<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'bank',
        'amount',
        'date',
        'reference',
        'meta_data',
        'user_id',
    ];
    public function webhook(): HasOne
    {
        return $this->hasOne(Webhook::class);
    }

    protected $casts = ['meta_data' => 'array'];
}
