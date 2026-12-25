<?php

namespace App\Models;

use Database\Factories\ReadingHistoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'document_id',
    'current_page',
    'total_pages',
    'last_read_at',
])]
class ReadingHistory extends Model
{
    /** @use HasFactory<ReadingHistoryFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'current_page' => 'integer',
            'total_pages' => 'integer',
            'last_read_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Document, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->total_pages <= 0) {
            return 0;
        }

        return (int) min(100, max(0, round(($this->current_page / $this->total_pages) * 100)));
    }
}
