<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserBan
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string $identifier
 * @property string $reason
 * @property string|null $ip_address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class UserBan extends Model
{
	protected $table = 'user_bans';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'user_id' => 'int'
	];

	protected $fillable = [
		'id',
		'user_id',
		'identifier',
		'reason',
		'ip_address'
	];
}
