<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'company_name',
        'about',
        'vision',
        'mission',
        'address',
        'email',
        'phone',
        'logo'
    ];
}