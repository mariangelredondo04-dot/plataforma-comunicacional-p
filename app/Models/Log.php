<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    protected $fillable = ['user_name', 'user_role', 'action', 'description'];
    public static function register($action, $description)
{
    if (auth()->check()) {
        self::create([
            'user_name' => auth()->user()->name,
            'user_role' => auth()->user()->role ?? 'Docente',
            'action' => $action,
            'description' => $description,
        ]);
    }
}
}