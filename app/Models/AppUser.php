<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AppUser extends Model
{
    protected $table = 'app_users';
    protected $fillable = ['username','password_hash','full_name','is_active'];
    protected $hidden = ['password_hash'];
    protected $casts = ['is_active' => 'boolean'];
}