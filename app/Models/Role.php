<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasUuids;

    protected $quarded = ['id'];
    protected $table = 'roles';
    public $incrementing = false;
    protected $keytype = 'string';

    public function user(){
        return $this->belongsTo(User::class);
    }
}
