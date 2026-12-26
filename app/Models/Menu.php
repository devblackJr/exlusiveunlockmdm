<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Menu
 * 
 * @property int $id
 * @property string $name
 * @property bool $is_visible
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|MenuItem[] $menu_items
 * @property Collection|MenuLocation[] $menu_locations
 *
 * @package App\Models
 */
class Menu extends Model
{
	protected $table = 'menus';

	protected $casts = [
		'is_visible' => 'bool'
	];

	protected $fillable = [
		'name',
		'is_visible'
	];

	public function menu_items()
	{
		return $this->hasMany(MenuItem::class);
	}

	public function menu_locations()
	{
		return $this->hasMany(MenuLocation::class);
	}
}
