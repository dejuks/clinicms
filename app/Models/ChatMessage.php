<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = ['conversation_id', 'user_id', 'body', 'patient_id', 'lab_request_id'];

    public function conversation()
    {
        return $this->belongsTo(ChatConversation::class, 'conversation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function labRequest()
    {
        return $this->belongsTo(LabRequest::class);
    }

    public function attachments()
    {
        return $this->hasMany(ChatAttachment::class, 'message_id');
    }
}
