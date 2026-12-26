<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MenuLocation
 * 
 * @property int $id
 * @property int $menu_id
 * @property string $location
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Menu $menu
 *
 * @package App\Models
 */
class MenuLocation extends Model
{
	protected $table = 'menu_locations';

	protected $casts = [
		'menu_id' => 'int'
	];

	protected $fillable = [
		'menu_id',
		'location'
	];

	public function menu()
	{
		return $this->belongsTo(Menu::class);
	}
}
