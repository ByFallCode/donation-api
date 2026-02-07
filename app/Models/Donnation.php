<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donnation extends Model
{
    /** @use HasFactory<\Database\Factories\DonnationFactory> */
    use HasFactory;

    protected $fillable = [
        'amount',
        'user_id',
        'project_id',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function project() {
        return $this->belongsTo(Project::class);
    }


}
