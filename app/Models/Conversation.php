<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

#[Fillable([
    'user_id',
    'vehicle_id',
    'title',
    'message_count',
    'history_blob',
])]
class Conversation extends Model
{
    /**
     * @var list<string>
     */
    protected $hidden = [
        'history_blob',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'vehicle_id' => 'integer',
        'message_count' => 'integer',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Vehicle, $this>
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Compress a message list into gzipped JSON bytes for history_blob.
     *
     * @param  array<int, array<string, mixed>>  $messages
     */
    public static function encodeHistory(array $messages): string
    {
        $json = json_encode(array_values($messages), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new RuntimeException('Failed to encode conversation history to JSON.');
        }

        $compressed = gzencode($json, 6);
        if ($compressed === false) {
            throw new RuntimeException('Failed to compress conversation history.');
        }

        return $compressed;
    }

    /**
     * Decompress and decode history_blob into an array of messages.
     *
     * @return array<int, array<string, mixed>>
     */
    public function decodeHistory(): array
    {
        $blob = $this->history_blob;
        if (! is_string($blob) || $blob === '') {
            return [];
        }

        $decompressed = @gzdecode($blob);
        $rawJson = $decompressed !== false ? $decompressed : $blob;

        $decoded = json_decode($rawJson, true);
        if (! is_array($decoded) || ! array_is_list($decoded)) {
            return [];
        }

        return $decoded;
    }
}
