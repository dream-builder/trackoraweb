<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapSetting extends Model
{
    protected $table = 'MapSettings';

    protected $primaryKey = 'Id';

    const CREATED_AT = 'CreatedAt';
    const UPDATED_AT = 'UpdatedAt';

    protected $fillable = [
        'InitLat',
        'InitLng',
        'Zoom',
        'Country',
        'MapSearchType',
        'MapKey'
    ];
}
