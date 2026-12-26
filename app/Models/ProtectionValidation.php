<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProtectionValidation
 * 
 * @property int $id
 * @property int $user_id
 * @property Carbon $ttl
 * @property string $validation_result
 *
 * @package App\Models
 */
class ProtectionValidation extends Model
{
	protected $table = 'protection_validations';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'ttl' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'ttl',
		'validation_result'
	];
}
