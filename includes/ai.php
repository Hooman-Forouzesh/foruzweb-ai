<?php

declare(strict_types=1);

class AI
{
    private string $endpoint = "https://openrouter.ai/api/v1/chat/completions";

    public function ask(string $prompt, array $history = []): array
    {
        $messages = [];

        $messages[] = [
            "role" => "system",
            "content" => "You are ForuzWeb AI Assistant. Be professional, accurate and helpful."
        ];

        foreach ($history as $item) {
            $messages[] = [
                "role" => $item["role"],
                "content" => $item["message"]
            ];
        }

        $messages[] = [
            "role" => "user",
            "content" => $prompt
        ];

        $payload = [

            "model" => OPENROUTER_MODEL,

            "messages" => $messages,

            "temperature" => 0.7,

            "max_tokens" => 2048,

            "stream" => false

        ];

        $ch = curl_init($this->endpoint);

        curl_setopt_array($ch, [

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_POST => true,

            CURLOPT_TIMEOUT => REQUEST_TIMEOUT,

            CURLOPT_SSL_VERIFYPEER => false,

            CURLOPT_SSL_VERIFYHOST => false,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_HTTPHEADER => [

                "Authorization: Bearer " . OPENROUTER_API_KEY,

                "Content-Type: application/json"

            ],

            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE)

        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {

            throw new Exception(curl_error($ch));

        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        $json = json_decode($response, true);

        if ($status !== 200) {

            writeLog("HTTP: " . $status);

            writeLog($response);

            die($response);

        }

        return [

            "message" => $json["choices"][0]["message"]["content"] ?? "",

            "prompt_tokens" => $json["usage"]["prompt_tokens"] ?? 0,

            "completion_tokens" => $json["usage"]["completion_tokens"] ?? 0,

            "total_tokens" => $json["usage"]["total_tokens"] ?? 0

        ];
    }
}