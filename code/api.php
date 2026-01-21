<?php
/** 
 * Front door script for the API
 * 
 * This a simple API that returns data about author, content,
 * developer, award and award edit
 * 
 * @author Will Doney
 * 
 * @version Assessment 1
 */
 
header('Content-Type: application/json');

function api_key() {
 
    $allHeaders = getallheaders();
    
    if (array_key_exists('Authorization', $allHeaders)) {
        $authorizationHeader = $allHeaders['Authorization'];
    } elseif (array_key_exists('authorization', $allHeaders)) {
        $authorizationHeader = $allHeaders['authorization'];
    } else {
        // You should throw an exception here.
        exit("Authorization Header Not Found");
    }
    
    // Check if the bearer token is present.
    if (substr($authorizationHeader, 0, 7) != 'Bearer ') {
        // You should throw an exception here.
        exit("Invalid Authorization Header");
    }
    
    return trim(substr($authorizationHeader, 7));  
}
 
// The return value of the require statement is the  
// return value of the included file.
$env = require 'env.php';
 
if ($env['api_key'] != api_key()) {
    exit("Invalid Key");
}
 
echo "Valid key";
 
require 'exceptionHandler.php';
require 'autoloader.php';

try {
    switch (parse_url($_SERVER['REQUEST_URI'])['path'])
    {
        case '/code/author':
            $endpoint = new Author();
            break;
        case '/code/content':
            $endpoint = new Content();
            break;
        case '/code/developer':
            $endpoint = new Developer();
            break;
        case '/code/award':
            $endpoint = new Award();
            break;
        case '/code/award_edit':
            $endpoint = new AwardEdit();
            break;
        default:
        throw new ClientError("Endpoint not found", 404);
    }
 
    $data = $endpoint->getData();
 
} catch (ClientError $exception) {
 
    switch ($exception->getCode()) 
    {
        case 400:
            http_response_code(400);
            $data = "Bad request: " . $exception->getMessage();
            break;
        case 401:
            http_response_code(401);
            $data = "Unauthorized: " . $exception->getMessage();
            break;
        case 403:
            http_response_code(403);
            $data = "Forbidden: " . $exception->getMessage();
            break;
        case 404:
            http_response_code(404);
            $data = "Not found: " . $exception->getMessage();
            break;
        case 405:
            http_response_code(405);
            $data = "Method not allowed: " . $exception->getMessage();
            break;
        default:
            throw new Exception("Unknown error", 500);
    }
} 
 
echo json_encode($data);