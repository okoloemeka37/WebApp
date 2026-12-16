<?php

namespace App\Models\chat;

use Illuminate\Database\Eloquent\Model;

class MediaDetails extends Model
{
    protected $table='mediaDetails';
    protected $fillable=['documentName','pageCount','waveform','seconds','thumbnailBase64','url','width','height','fileLength','mimetype','group_id','message_id','type'];

    protected $casts = [
    'waveform' => 'array',
];

    }
