<?php

namespace App\Models; // <-- INI BAGIAN YANG PENTING

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory; // <-- Tambahkan ini juga, ini praktik yang baik

    protected $fillable = ['name','description','deadline','status'];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'project_user');
    }
}