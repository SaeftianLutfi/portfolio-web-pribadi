<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CVProfile extends Model
{
    use HasFactory;
    protected $table = 'cv_profiles';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'title',
        'slug',
        'target_position',
        'profesional_summary',
        'template',
        'show_photo',
        'show_summary',
        'show_projects',
        'show_experiences',
        'show_educations',
        'show_certificates',
        'show_skills',
        'is_active',
        'is_default'
    ];

    protected function cast():array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function experiences(): BelongsToMany
    {
        return $this->belongsToMany(
            Experience::class,
            'cv_profile_experiences',
            'cv_profile_id',
            'experience_id'
        )->withTimestamps();
    }

    public function educations(): BelongsToMany
    {
        return $this->belongsToMany(
            Education::class,
            'cv_profile_educations',
            'cv_profile_id',
            'education_id'
        )->withTimestamps();
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(
            Skill::class,
            'cv_profile_skills',
            'cv_profile_id',
            'skill_id'
        )->withTimestamps();
    }

    public function certificates(): BelongsToMany
    {
        return $this->belongsToMany(
            Certificate::class,
            'cv_profile_certificates',
            'cv_profile_id',
            'certificate_id'
        )->withTimestamps();
    }
}
