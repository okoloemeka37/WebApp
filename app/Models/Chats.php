<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Chats extends Model
{
    protected $table = 'chats';

    protected $fillable = [
        'status',
        'source',
        'participant_contact_id',
        'message_timestamp',
        'quoted_message_id',
        'is_from_me',
        'body',
        'message_type',
        'sender_name',
        'group_id',
        'message_id',
    ];

  protected static function booted()
{
    static::creating(function ($chat) {
        \Log::info('Creating chat event fired');

        $chat->uuid = (string) Str::uuid();

        \Log::info('Generated UUID: ' . $chat->uuid);
    });
}
}