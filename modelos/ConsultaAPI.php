<?php

// ini_set('display_errors', 1);
// error_reporting(E_ALL);

// class ConsultaAPI
// {
//     private $token = "sk_9829.XVWj459Lv168Qas9kJt2FQvMouV8E1sP";

//     public function query($tipo, $numero)
//     {
//         $base_url = "https://api.decolecta.com/v1/";

//         if ($tipo === "dni") {
//             $url = $base_url . "reniec/dni?numero=" . urlencode($numero) . "&token=" . urlencode($this->token);
//         } elseif ($tipo === "ruc") {
//             $url = $base_url . "sunat/ruc/full?numero=" . urlencode($numero) . "&token=" . urlencode($this->token);
//         } else {
//             return json_encode(["success" => false, "message" => "Tipo de consulta no válido"]);
//         }

//         $curl = curl_init();

//         curl_setopt_array($curl, array(
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 30,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'GET',
//             CURLOPT_HTTPHEADER => array('Content-Type: application/json'),
//             CURLOPT_CAINFO => $_SERVER['DOCUMENT_ROOT'] . '/cretificado/cacert-2025-02-25.pem'
//         ));

//         $response = curl_exec($curl);

//         if (curl_errno($curl)) {
//             $error = curl_error($curl);
//             curl_close($curl);
//             return json_encode([
//                 "success" => false,
//                 "message" => "Error cURL: " . $error
//             ]);
//         }

//         curl_close($curl);
//         return $response;
//     }
// }

// <?php
// ConsultaAPI.php
// Clase para interactuar con la API de consultas de DNI y RUC en Perú.

ini_set('display_errors', 1);
error_reporting(E_ALL);

class ConsultaAPI
{
    private const BASE_URL = "https://api.decolecta.com/v1/";
    private const ENDPOINTS = [
        'dni' => 'reniec/dni',
        'ruc' => 'sunat/ruc/full'
    ];

    private string $token;
    private string $certPath;

    public function __construct(string $token, string $certPath)
    {
        $this->token = $token;
        $this->certPath = $certPath;
    }

    /**
     * Realiza una consulta a la API.
     * 
     * @param string $tipo   Tipo de consulta: 'dni' o 'ruc'
     * @param string $numero Número a consultar
     * @return array|string   Respuesta de la API o error
     */
    public function query(string $tipo, string $numero): array
    {
        if (!isset(self::ENDPOINTS[$tipo])) {
            return [
                "success" => false,
                "message" => "Tipo de consulta no válido"
            ];
        }

        $url = self::BASE_URL . self::ENDPOINTS[$tipo] . "?numero=" . urlencode($numero) . "&token=" . urlencode($this->token);

        $response = $this->makeRequest($url);

        if ($response['success']) {
            return json_decode($response['data'], true);
        }

        return $response;
    }

    /**
     * Ejecuta una solicitud cURL GET.
     * 
     * @param string $url URL a consultar
     * @return array
     */
    private function makeRequest(string $url): array
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_CAINFO => $this->certPath
        ]);

        $data = curl_exec($curl);

        if (curl_errno($curl)) {
            $error = curl_error($curl);
            curl_close($curl);
            return [
                "success" => false,
                "message" => "Error cURL: " . $error
            ];
        }

        curl_close($curl);

        return [
            "success" => true,
            "data" => $data
        ];
    }
}
