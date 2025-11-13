<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alphalist extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'alphalists'; // plural, matches DB

    protected $fillable = [
        'rank',
        'last_name',
        'first_name',
        'middle_name',
        'qual',
        'badge_number',
        'birthdate',
        'date_entered_service',
        'designation',
        'designation_date',
        'last_promotion_date',
        'degree_course',
        'trainigs',
        'pstatus',
        'pstatus_date',
        'rank_status',
        'unit',
        'sub_unit',
        'station',
        'gender',
        'civil_status',
        'religion',
        'email',
        'phone_number',
        'tin',
        'gsis_number',
        'philhealth_number',
        'pagibig_number',
        'address'
    ];
}
