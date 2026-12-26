<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Passkey
 * 
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $credential_id
 * @property array $credential
 * @property Carbon|null $last_used_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Passkey extends Model
{
	protected $table = 'passkeys';

	protected $casts = [
		'user_id' => 'int',
		'credential' => 'json',
		'last_used_at' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'name',
		'credential_id',
		'credential',
		'last_used_at'
	];
}
