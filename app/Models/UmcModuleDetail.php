<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmcModuleDetail extends Model
{
    protected $fillable = [
        'application_version_id',
        'parent_program',
        'parent_course_code_name',
        'program_accreditation_status',
        'parent_course_credit',
        'parent_course_slt',
        'unbundling_model',
        'module_count',
        'slt_alignment_confirmed',
    ];

    protected $casts = [
        'parent_course_credit' => 'decimal:2',
        'parent_course_slt' => 'decimal:2',
        'module_count' => 'integer',
        'slt_alignment_confirmed' => 'boolean',
    ];

    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(ApplicationVersion::class);
    }
}