<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserJob
 * 
 * @property int $id
 * @property int $user_id
 * @property string $username
 * @property string $model
 * @property string $jobs
 * @property string $status
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class UserJob extends Model
{
	protected $table = 'user_jobs';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'id',
		'user_id',
		'username',
		'model',
		'jobs',
		'status',
		'ip_address'
	];
}
