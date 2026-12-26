<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Client
 * 
 * @property int $id
 * @property string $name
 * @property string|null $website
 * @property string $api_key
 * @property string|null $api_token
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ClientAccount[] $client_accounts
 *
 * @package App\Models
 */
class Client extends Model
{
	protected $table = 'clients';

	protected $hidden = [
		'api_token'
	];

	protected $fillable = [
		'name',
		'website',
		'api_key',
		'api_token',
		'status'
	];

	public function client_accounts()
	{
		return $this->hasMany(ClientAccount::class);
	}
}
