<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ReceivingAccount
 * 
 * @property int $id
 * @property string $bank_code
 * @property string $bank_name
 * @property string $holder
 * @property string $account_number
 * @property string $type
 * @property bool $active
 * @property int $sort
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class ReceivingAccount extends Model
{
	protected $table = 'receiving_accounts';

	protected $casts = [
		'active' => 'bool',
		'sort' => 'int'
	];

	protected $fillable = [
		'bank_code',
		'bank_name',
		'holder',
		'account_number',
		'type',
		'active',
		'sort'
	];
}
