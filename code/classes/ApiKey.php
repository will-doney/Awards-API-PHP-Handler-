<?php
header('Content-Type: application/json');

class ApiException extends Exception {}

class ApiKey {
    private $apiKey;

    public function __construct($key) {
        $this->setApiKey($key);
    }

    private function setApiKey($key) {
        $this->apiKey = $key;
    }

    public function validateApiKey($clientKey) {
        $decodedKey = base64_decode($clientKey);
        if ($this->apiKey !== $decodedKey) {
            throw new ApiException("Invalid API Key", 401);
        }
    }
}

function getApiKeyFromHeader() {
    $allHeaders = getallheaders();

    if (array_key_exists('Authorization', $allHeaders)) {
        $authorizationHeader = $allHeaders['Authorization'];
    } elseif (array_key_exists('authorization', $allHeaders)) {
        $authorizationHeader = $allHeaders['authorization'];
    } else {
        throw new ApiException("Authorization Header Not Found", 400);
    }

    if (substr($authorizationHeader, 0, 7) != 'Bearer ') {
        throw new ApiException("Invalid Authorization Header", 400);
    }

    return trim(substr($authorizationHeader, 7));
}

try {
    $env = require 'env.php';
    $apiKeyHandler = new ApiKey($env['api_key']);

    $clientKey = getApiKeyFromHeader();
    $apiKeyHandler->validateApiKey($clientKey);

    echo json_encode(["message" => "Valid Key"]);
} catch (ApiException $e) {
    http_response_code($e->getCode());
    echo json_encode(["error" => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "An unexpected error occurred"]);
}