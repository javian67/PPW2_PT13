<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'job_id', 'cv', 'status'
    ];
    
    // Pastikan relasi ke User dan Job sudah ada
    public function user() { 
        return $this->belongsTo(User::class); 
    }
    
    public function job() { 
        return $this->belongsTo(Job::class); 
    }
}