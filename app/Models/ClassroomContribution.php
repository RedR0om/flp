<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $section_id
 * @property int $learners_eligible
 * @property int $learners_reached
 * @property string $concern
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'section_id', 'learners_eligible', 'learners_reached', 'concern', 'status'])]
class ClassroomContribution extends Model
{
    public const STATUS_PENDING = 'pending';

    /**
     * @var list<string>
     */
    public const CONCERNS = [
        'Learning-material follow-up',
        'Learner reach',
        'Connectivity',
        'Classroom readiness',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Section, $this>
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'learners_eligible' => 'integer',
            'learners_reached' => 'integer',
        ];
    }
}
