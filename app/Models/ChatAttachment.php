<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatAttachment extends Model
{
    protected $fillable = ['message_id', 'original_name', 'path', 'mime_type', 'size'];

    public function message()
    {
        return $this->belongsTo(ChatMessage::class, 'message_id');
    }

    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function humanSize(): string
    {
        $s = $this->size;
        return $s >= 1048576 ? round($s / 1048576, 1) . ' MB' : max(1, round($s / 1024)) . ' KB';
    }
}
