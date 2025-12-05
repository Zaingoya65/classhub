<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';
    
    protected $fillable = [
        'cr_id',
        'name',
        'class_code',
        'description',
    ];

    public function cr()
    {
        return $this->belongsTo(User::class, 'cr_id');
    }

    public function joinRequests()
    {
        return $this->hasMany(ClassJoinRequest::class, 'class_id');
    }

    public static function generateClassCode()
    {
        do {
            $letters = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4));
            $numbers = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT);
            $code = $letters . $numbers;
        } while (self::where('class_code', $code)->exists());
        
        return $code;
    }
}
