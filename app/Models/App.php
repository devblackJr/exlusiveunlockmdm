<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\AppFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class App extends Model
{
    /** @use HasFactory<AppFactory> */
    use HasFactory;

    protected $fillable = ['name'];
}
