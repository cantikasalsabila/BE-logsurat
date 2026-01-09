<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminConfig extends Model
{
    use HasFactory;

    protected $table = 'admin_config';
    
    protected $fillable = ['password, edit_password'];
    
    protected $hidden = ['password, edit_password'];

   
}