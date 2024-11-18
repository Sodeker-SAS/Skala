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
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', env('BREVO_API_KEY'));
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
                'email' => env('BREVO_FROM_EMAIL'),
                'name' => env('BREVO_FROM_NAME')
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
