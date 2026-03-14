<?php

namespace App\Models;

use App\Traits\DBMarkTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $sender_id
 * @property int $recipient_id
 * @property string $body
 * @property bool $is_read
 *
 * @property User $sender
 * @property User $recipient
 */
class Message extends Model
{
    use DBMarkTrait;

    protected $table = 'messages';
    protected $fillable = [
        'sender_id',
        'recipient_id',
        'body',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function markAsRead(): void
    {
        if (!$this->is_read) {
            $this->update(['is_read' => true]);
        }
    }
}
