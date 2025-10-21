<?php

class Gemini
{
    public $api_key = "AIzaSyCBky2VwYbk09mu9RBFORuqAJDy-5WrYj8";
    public $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

    public function gerar_resposta($prompt)
    {
        $data = array(
        "contents" => array(
                array(
                    "parts" => array(
                        array(
                            "text" => $prompt
                        )
                    )
                )
            )
        );
        $json_payload = json_encode($data);

        $ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent");

        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_payload);

        $headers = array(
            'Content-Type: application/json',
            "x-goog-api-key: AIzaSyCBky2VwYbk09mu9RBFORuqAJDy-5WrYj8" // Aqui a variável $api_key é inserida no Header
        );
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);

        curl_close($ch);

        $result_object = json_decode($response, true);

        return $result_object['candidates'][0]['content']['parts'][0]['text'] ?? "Erro ao obter resposta da IA.";
    }

    //
}

?>