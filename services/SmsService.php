<?php

namespace app\services;

use Yii;
use yii\base\Component;

class SmsService extends Component
{
    public string $apiKey = '';
    public string $sender = 'INFORM';

    public function send(string $phone, string $message): bool
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (empty($phone)) {
            return false;
        }

        $data = [
            'apikey' => $this->apiKey,
            'send'   => [
                [
                    'to'   => $phone,
                    'text' => $message,
                    'from' => $this->sender,
                ],
            ],
        ];

        $ch = curl_init('https://smspilot.ru/api2.php');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response !== false) {
            $result = json_decode($response, true);

            // Emulator key returns auth error — log as simulated send
            if (isset($result['error']['code']) && $result['error']['code'] === 101 && $this->apiKey === 'эмулятор') {
                Yii::info("[ЭМУЛЯТОР] SMS на {$phone}: {$message}", __METHOD__);
                return true;
            }

            if (isset($result['send']) && empty($result['error'])) {
                Yii::info("SMS отправлен на {$phone}: {$message}", __METHOD__);
                return true;
            }
        }

        Yii::error("Ошибка отправки SMS на {$phone}: {$response}", __METHOD__);
        return false;
    }
}
