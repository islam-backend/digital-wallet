<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'body',
        'status',
        'error',
        'processed_at',
    ];
}
