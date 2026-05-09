<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // 1. Kolom apa saja yang boleh diisi lewat form (Mass Assignment)
    protected $fillable = ['user_id', 'title', 'category', 'location', 'description', 'status', 'attachment'];

    // 2. Relasi ke tabel users (Kebalikan dari One-to-Many)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}