<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InstalledApp extends Model
{
    protected $table = 'installed_apps';
    public $timestamps = false;
    protected $fillable = [
        'device_id','package_name','app_label','version_name',
        'version_code','is_system','first_seen','last_seen',
    ];
    protected $casts = ['is_system' => 'boolean'];
}