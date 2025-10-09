<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'issuer',
        'year',
        'certificate_url',
        'display_order',
    ];

    protected $casts = [
        'year' => 'integer',
        'display_order' => 'integer',
    ];

    // Scope untuk mengurutkan berdasarkan display_order
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
