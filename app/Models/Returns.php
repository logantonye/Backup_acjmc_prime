<?php

namespace App\Models;

use App\Observers\ReturnsObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(ReturnsObserver::class)]
class Returns extends Model
{
    protected $fillable = [
        'returnable_id',
        'returnable_type',
        'quarter_id',
        'title',
        'status',
        'recipient_id',
        'return_type_id',
        'started_at',
        'ended_at',
        // Magistrate Court - Brought Forward
        'bf_criminal_charges',
        'bf_remand_applications',
        'bf_continued_detention',
        'bf_private_complaints',
        'bf_old_dpp_cases',
        // Magistrate Court - Pending
        'pending_criminal_charges',
        'pending_remand_applications',
        'pending_continued_detention',
        'pending_private_complaints',
        'pending_old_dpp_cases',
        // High Court - Brought Forward
        'bf_criminal_cases_hc',
        'bf_bail_applications',
        'bf_criminal_appeals',
        // High Court - Pending
        'pending_criminal_cases_hc',
        'pending_bail_applications',
        'pending_criminal_appeals',
        // Common fields
        'court_name',
        'magistrate_name',
        'judge_name',
        'judicial_division',
    ];

    protected function casts()
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function returnable()
    {
        return $this->morphTo();
    }

    public function quarter()
    {
        return $this->belongsTo(Quarter::class);
    }

    public function type()
    {
        return $this->belongsTo(ReturnType::class, 'return_type_id');
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function cases()
    {
        return $this->belongsToMany(Cases::class, 'cases_returns', 'returns_id', 'cases_id');
    }

    public function courtCases()
    {
        return $this->belongsToMany(CourtCase::class, 'court_case_returns', 'returns_id', 'court_case_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    /**
     * Get cases by section type (brought_forward, assigned, disposed)
     */
    public function casesBySection($sectionType)
    {
        return $this->cases()->wherePivot('section_type', $sectionType);
    }

    /**
     * Get court cases by section type (brought_forward, assigned, disposed)
     */
    public function courtCasesBySection($sectionType)
    {
        return $this->courtCases()->wherePivot('section_type', $sectionType);
    }

    /**
     * Get cases by section and category
     */
    public function casesBySectionAndCategory($sectionType, $categoryName)
    {
        return $this->cases()
            ->wherePivot('section_type', $sectionType)
            ->whereHas('category', function ($query) use ($categoryName) {
                $query->where('name', $categoryName);
            });
    }

    /**
     * Get court cases by section and category
     */
    public function courtCasesBySectionAndCategory($sectionType, $categoryName)
    {
        return $this->courtCases()
            ->wherePivot('section_type', $sectionType)
            ->whereHas('category', function ($query) use ($categoryName) {
                $query->where('name', $categoryName);
            });
    }

    /**
     * Check if this return is for a magistrate court
     */
    public function isMagistrateCourt()
    {
        return in_array($this->returnable_type, [
            'App\\Models\\Profiles\\MagistrateCourt',
            'App\\Models\\Profiles\\MagistrateFamilyCourt',
        ]);
    }

    /**
     * Check if this return is for a high court
     */
    public function isHighCourt()
    {
        return in_array($this->returnable_type, [
            'App\\Models\\Profiles\\HighCourt',
            'App\\Models\\Profiles\\HighCourtFamilyCourt',
        ]);
    }
}
