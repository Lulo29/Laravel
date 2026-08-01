<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\NewMessageNotification;

class Message extends Model
{ 
    protected $fillable = ['exchange_id', 'sender_id', 'content', 'file_path', 'file_name'];


    protected static function booted()
    {
        static::created(function ($message) {
            // 1. Récupère l'échange lié au message pour identifier les participants
            $exchange = $message->exchange;
            if (!$exchange) return;

            // 2. Détermine dynamiquement le destinataire (l'autre participant)
            $recipientId = ($message->sender_id === $exchange->requester_id) 
                ? $exchange->provider_id 
                : $exchange->requester_id;

            $recipient = User::find($recipientId);

            // 3. Déclenche l'envoi de la notification de nouveau message
            if ($recipient) {
                $recipient->notify(new NewMessageNotification($message));
            }
        });
    }

    public function exchange()
    {
        return $this->belongsTo(Exchange::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
