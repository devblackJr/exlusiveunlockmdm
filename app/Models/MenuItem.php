<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MenuItem
 * 
 * @property int $id
 * @property int $menu_id
 * @property int|null $parent_id
 * @property string $type
 * @property string $title
 * @property string|null $url
 * @property string|null $route
 * @property array|null $route_parameters
 * @property string|null $linkable_type
 * @property int|null $linkable_id
 * @property string|null $target
 * @property string|null $rel
 * @property string|null $icon
 * @property string|null $classes
 * @property array|null $data
 * @property bool $is_visible
 * @property int $order
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Menu $menu
 * @property MenuItem|null $menu_item
 * @property Collection|MenuItem[] $menu_items
 *
 * @package App\Models
 */
class MenuItem extends Model
{
	protected $table = 'menu_items';

	protected $casts = [
		'menu_id' => 'int',
		'parent_id' => 'int',
		'route_parameters' => 'json',
		'linkable_id' => 'int',
		'data' => 'json',
		'is_visible' => 'bool',
		'order' => 'int'
	];

	protected $fillable = [
		'menu_id',
		'parent_id',
		'type',
		'title',
		'url',
		'route',
		'route_parameters',
		'linkable_type',
		'linkable_id',
		'target',
		'rel',
		'icon',
		'classes',
		'data',
		'is_visible',
		'order'
	];

	public function menu()
	{
		return $this->belongsTo(Menu::class);
	}

	public function menu_item()
	{
		return $this->belongsTo(MenuItem::class, 'parent_id');
	}

	public function menu_items()
	{
		return $this->hasMany(MenuItem::class, 'parent_id');
	}
}
