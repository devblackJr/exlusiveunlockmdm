<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class HwidLog
 * 
 * @property int $id
 * @property int $user_id
 * @property string|null $old_hwid
 * @property string $new_hwid
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 *
 * @package App\Models
 */
class HwidLog extends Model
{
	protected $table = 'hwid_logs';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'id',
		'user_id',
		'old_hwid',
		'new_hwid',
		'ip_address'
	];
}
