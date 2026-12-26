<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TimedAppBlock extends Model
{
    protected $table = 'timed_app_blocks';
    protected $fillable = ['device_id','package_name','block_from','block_to','days_of_week','enabled'];
    protected $casts = ['enabled' => 'boolean'];
}