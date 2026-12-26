<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ClientAccount
 * 
 * @property int $id
 * @property int $client_id
 * @property string|null $telegram_bot_token
 * @property string|null $telegram_chat_id
 * @property string|null $server_name
 * @property float $valor_peso
 * @property int $max_minutes_verify
 * @property string|null $label
 * @property string|null $clabe
 * @property string|null $bank_code
 * @property string|null $bank_name
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Client $client
 *
 * @package App\Models
 */
class ClientAccount extends Model
{
	protected $table = 'client_accounts';

	protected $casts = [
		'client_id' => 'int',
		'valor_peso' => 'float',
		'max_minutes_verify' => 'int',
		'is_active' => 'bool'
	];

	protected $hidden = [
		'telegram_bot_token'
	];

	protected $fillable = [
		'client_id',
		'telegram_bot_token',
		'telegram_chat_id',
		'server_name',
		'valor_peso',
		'max_minutes_verify',
		'label',
		'clabe',
		'bank_code',
		'bank_name',
		'is_active'
	];

	public function client()
	{
		return $this->belongsTo(Client::class);
	}
}
