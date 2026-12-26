<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ProtectionShopToken
 * 
 * @property int $id
 * @property int $user_id
 * @property string $number
 * @property Carbon $expires
 * @property string $success_url
 * @property string $cancel_url
 * @property string $success_url_title
 * @property string $cancel_url_title
 * @property string $shop_url
 *
 * @package App\Models
 */
class ProtectionShopToken extends Model
{
	protected $table = 'protection_shop_tokens';
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'expires' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'number',
		'expires',
		'success_url',
		'cancel_url',
		'success_url_title',
		'cancel_url_title',
		'shop_url'
	];
}
