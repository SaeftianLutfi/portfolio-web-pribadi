<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;
    protected $table = 'skills';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'name',
        'category',
        'description',
        'icon',
        'sort_order',
        'is_active'
    ];

    protected function cast():array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_technologies',
            'skill_id',
            'project_id'
        )->withTimestamps();
    }

    public function cvProfile(): BelongsToMany
    {
        return $this->belongsToMany(
            CVProfile::class,
            'cv_profile_skills',
            'skill_id',
            'cv_profile_id'
        )->withTimestamps();
    }
}
