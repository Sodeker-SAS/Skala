<?php

namespace App\Services;

use SendinBlue\Client\Api\TransactionalEmailsApi;
use SendinBlue\Client\Configuration;
use GuzzleHttp\Client;

class BrevoService
{
    protected $apiInstance;

    public function __construct()
    {
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', config('services.brevo.api_key') );
        $this->apiInstance = new TransactionalEmailsApi(
            new Client(),
            $config
        );
    }

    public function sendEmail($to, $subject, $body)
    {
        $sendSmtpEmail = new \SendinBlue\Client\Model\SendSmtpEmail([
            'to' => $to,
            'sender' => [
                'email' => config('services.brevo.from_email'),
                'name' => config('services.brevo.from_name'),
            ],
            'subject' => $subject,
            'htmlContent' => $body
        ]);

        try {
            $result = $this->apiInstance->sendTransacEmail($sendSmtpEmail);
            return $result;
        } catch (Exception $e) {
            return 'Exception when calling TransactionalEmailsApi->sendTransacEmail: ' . $e->getMessage();
        } 
    }
}
