<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationCommande extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'commande_id',   // <-- Ajouté
        'email_sent',
        'whatsapp_sent',
        'sms_sent',
        'status_whatsapp',
        'status_email',
        'status_sms',
    ];

    // Relation avec la commande
    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commande_id');
    }
}
