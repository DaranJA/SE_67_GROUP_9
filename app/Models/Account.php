<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable; // ✅ ใช้ Authenticatable แทน Model
use Illuminate\Notifications\Notifiable;

class Account extends Authenticatable
{
    use HasFactory;

    protected $primaryKey = 'idAccount';
    protected $table = 'Account'; // ✅ ระบุชื่อตาราง (ถ้าชื่อไม่ตรงกับ Laravel naming convention)
    protected $fillable = ['username', 'password' , 'isAdmin']; // ✅ ต้องมี username และ password
    protected $hidden = ['password']; // ✅ ป้องกันไม่ให้ password ถูกเรียกใช้โดยตรง
    public $timestamps = false; 

    protected $casts = [
        'isAdmin' => 'boolean',
    ];

    
}
