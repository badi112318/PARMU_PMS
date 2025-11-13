<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ Para sa soft deletes
use Carbon\Carbon;

class Personnel extends Model
{
    use HasFactory, SoftDeletes; // ✅ Idagdag SoftDeletes trait

    protected $fillable = [
        'rank',
        'name',
        'birth_date',
        'unit',
        'sub_unit',
        'designation',
        'designation_status',
        'pstatus',
        'education',
        'eligibility',
        'training',
        'date_entered_service',
        'time_in_grade',
        'address',
    ];

    // ✅ Automatically compute "age" kapag tinawag
    protected $appends = ['age'];

    /**
     * Get age from birth_date
     *
     * @return int|null
     */
    public function getAgeAttribute()
    {
        if (!empty($this->birth_date)) {
            return Carbon::parse($this->birth_date)->age;
        }
        return null;
    }

    /**
     * Optional: Scope to filter by search keyword
     * Example usage: Personnel::search('John')->get();
     */
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('rank', 'like', "%{$keyword}%")
                  ->orWhere('designation', 'like', "%{$keyword}%")
                  ->orWhere('unit', 'like', "%{$keyword}%")
                  ->orWhere('sub_unit', 'like', "%{$keyword}%");
            });
        }
        return $query;
    }
}
