<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleAccount extends Model
{
    use HasFactory;

    protected $primaryKey = 'idRole_Account';
    protected $table = 'role_account'; // ชื่อตาราง Pivot

    protected $fillable = [
        'idRole',
        'idAccount'
    ];
}
