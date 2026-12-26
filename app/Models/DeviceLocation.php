<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DeviceLocation extends Model
{
    protected $table = 'device_locations';
    public $timestamps = false;
    protected $fillable = ['device_id','latitude','longitude','accuracy','battery_level','created_at'];
}