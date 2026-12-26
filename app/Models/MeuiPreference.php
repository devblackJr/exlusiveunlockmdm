<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MeuiPreference
 * 
 * @property string $key
 * @property array $preferences
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class MeuiPreference extends Model
{
	protected $table = 'meui_preferences';
	protected $primaryKey = 'key';
	public $incrementing = false;

	protected $casts = [
		'preferences' => 'json'
	];

	protected $fillable = [
		'preferences'
	];
}
