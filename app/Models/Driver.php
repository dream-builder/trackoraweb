<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $table = 'drivers';

    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'license_no',
        'license_type',
        'gender',
        'dob',
        'address',
        'userId',
    ];

    protected $casts = [
        'id' => 'integer',
        'userId' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
