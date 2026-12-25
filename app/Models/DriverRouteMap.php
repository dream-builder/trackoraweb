<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverRouteMap extends Model
{
    use HasFactory;

    protected $table = 'driver_route_map';
    protected $primaryKey = 'id';

    protected $fillable = [
        'driver_id',
        'route_id',
    ];

    // /**
    //  * Driver relationship
    //  */
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    /**
     * Route relationship
     */
    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }

    // -----------------

    //  use HasFactory;

    // protected $table = 'drivers';

    // protected $primaryKey = 'id';

    // protected $fillable = [
    //     'name',
    //     'phone',
    //     'email',
    //     'license_no',
    //     'license_type',
    //     'gender',
    //     'dob',
    //     'address',
    //     'userId',
    // ];

    protected $casts = [
        'id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
