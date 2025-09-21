<?php

namespace App\Services;

use Twilio\Rest\Client;
use Twilio\Exceptions\RestException;

class TwilioMessenger
{
    protected $twilio;
    protected $waFrom;
    protected $smsFrom;

    public function __construct()
    {
        $this->twilio  = new Client(env('TWILIO_ACCOUNT_SID'), env('TWILIO_AUTH_TOKEN'));
        $this->waFrom  = env('TWILIO_WHATSAPP_FROM');
        $this->smsFrom = env('TWILIO_SMS_FROM');
    }

    public function sendOrderSummary(array $data, string $phone): string
    {
        $message = "🎉 *Merci pour votre commande chez {$data['store_name']} !*\n\n";
        $message .= "📦 *Commande #{$data['numero_commande']}*\n\n";
        $message .= "👤 *Informations client :*\n";
        $message .= "Nom : {$data['client_name']}\n";
        $message .= "Téléphone : {$data['client_phone']}\n";
        $message .= "Email : {$data['client_email']}\n\n";
        $message .= "📍 *Adresse de livraison :*\n";
        $message .= "{$data['adresse']}\n";
        $message .= "{$data['ville']}, {$data['pays']}\n\n";
        $message .= "🛒 *Produits commandés :*\n";
        $message .= $data['produits'];
        $message .= "💰 *Montant total :* {$data['montant_total']} FCFA\n\n";
        $message .= "📝 *Mode de paiement :* {$data['mode_paiement']}\n\n";
        $message .= "🔗 *Consultez le détail de votre commande :* {$data['resume_link']}\n\n";
        $message .= "Pour toute question, n'hésitez pas à nous contacter.\nMerci de votre confiance en {$data['store_name']} ! 🙏";

        try {
            $this->twilio->messages->create(
                "whatsapp:$phone",
                ['from' => $this->waFrom, 'body' => $message]
            );
            return "Message envoyé via WhatsApp ✅";
        } catch (RestException $e) {
            $this->twilio->messages->create(
                $phone,
                ['from' => $this->smsFrom, 'body' => "Votre commande #{$data['numero_commande']} a été enregistrée. Merci !"]
            );
            return "WhatsApp indisponible, SMS envoyé ✅";
        }
    }

    public function sendSMS(string $phone, string $message)
    {
        try {
            $sms = $this->twilio->messages->create(
                $phone,
                [
                    'from' => $this->smsFrom,
                    'body' => $message
                ]
            );
            return $sms->sid;
        } catch (\Throwable $e) {
            \Log::error("Erreur envoi SMS: " . $e->getMessage());
            return false;
        }
    }
}
