<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'admission_number',
        'school_class_id',
    ];

    /**
     * Get the class that the student belongs to.
     *
     * @return BelongsTo<SchoolClass, $this>
     */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    /**
     * Filter students by search term (name or admission number) and optional class ID.
     *
     * @param  Builder<Student>  $query
     * @return Builder<Student>
     */
    public function scopeFilter(Builder $query, ?string $search = null, int|string|null $classId = null): Builder
    {
        if (filled($classId)) {
            $query->where('school_class_id', (int) $classId);
        }

        $term = trim((string) $search);

        if ($term !== '') {
            $query->where(function (Builder $subQuery) use ($term): void {
                $subQuery->where('name', 'like', "%{$term}%")
                    ->orWhere('admission_number', 'like', "%{$term}%");
            });
        }

        return $query;
    }
}
