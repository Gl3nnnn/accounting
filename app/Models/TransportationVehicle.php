<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransportationVehicle extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'transportation_vehicle';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'plate_no',
        'vehicle_name',
        'model',
        'make',
        'year',
        'color',
        'status',
        'remarks',
        'login_id',
        'last_update',
    ];

    public function updater()
    {
        return $this->belongsTo(User::class, 'login_id', 'id');
    }
}