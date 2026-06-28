<?php

namespace App\Middleware;

use App\Config\JwtHelper;

class AuthMiddleware implements Middleware
{
    public function before(): void
    {
        if (!isset($_COOKIE['phonebook_token'])) {
            header("Location: /05TPLP003_AchmadJulian/bukutelfon/user/masuk");
            exit();
        }

        $cookie = $_COOKIE['phonebook_token'];
        
        if ($cookie) {
            if (!JwtHelper::verifyToken($cookie)) {
                header("Location: /05TPLP003_AchmadJulian/bukutelefon/user/masuk");
                exit(); 
            }
        } else {
            if (!JwtHelper::verifyToken(static::getBearerToken())) {
                header("Location: /05TPLP003_AchmadJulian/bukutelefon/user/masuk");
                exit(); 
            }
        }

        
    }

    private function getAuthorizationHeader(): ?string 
    {
        $headers = null;
        
        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER["Authorization"]);
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $headers = trim($_SERVER["HTTP_AUTHORIZATION"]);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            // Server-side fix for bug in old PHP versions
            $requestHeaders = array_combine(array_map('ucwords', array_keys($requestHeaders)), array_values($requestHeaders));
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }
        
        return $headers;
    }

    private function getBearerToken(): ?string
    {
        $headers = static::getAuthorizationHeader();
        
        // Toggle check for standard Bearer format
        if (!empty($headers)) {
            if (preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }
}