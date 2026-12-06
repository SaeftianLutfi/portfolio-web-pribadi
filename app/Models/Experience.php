<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Experience extends Model
{
    use HasFactory;
    protected $table = 'experiences';
    protected $primaryKey = 'id';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'company',
        'position',
        'employment_type',
        'location',
        'description',
        'start_date',
        'end_date',
        'is_current',
        'sort_order'
    ];

    protected function cast():array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function cvProfile(): BelongsToMany
    {
        return $this->belongsToMany(
            CVProfile::class,
            'cv_profile_experiences',
            'experience_id',
            'cv_profile_id'
        )->withTimestamps();
    }
}
