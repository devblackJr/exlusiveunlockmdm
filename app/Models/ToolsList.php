<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ToolsList
 * 
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string $path
 * @property Carbon|null $created_at
 *
 * @package App\Models
 */
class ToolsList extends Model
{
	protected $table = 'tools_list';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'type',
		'path'
	];
}
