<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DeviceCommand
 *
 * @property string $id
 * @property string $device_id
 * @property int|null $user_id
 * @property string $type
 * @property array|null $payload
 * @property string $status
 * @property int $attempts
 * @property string|null $error
 * @property array|null $metrics
 * @property Carbon|null $sent_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $expires_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class DeviceCommand extends Model
{
	protected $table = 'device_commands';
	public $incrementing = false;
	protected $keyType = 'string';

	protected $casts = [
		'user_id' => 'int',
		'payload' => 'array',
		'metrics' => 'array',
		'attempts' => 'int',
		'sent_at' => 'datetime',
		'completed_at' => 'datetime',
		'expires_at' => 'datetime',
	];

	protected $fillable = [
		'id',
		'device_id',
		'user_id',
		'type',
		'payload',
		'status',
		'attempts',
		'error',
		'metrics',
		'sent_at',
		'completed_at',
		'expires_at',
	];
}