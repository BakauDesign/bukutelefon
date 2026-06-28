<?php

namespace App\Config;

use Firebase\JWT\JWT;
use App\Model\User;
use Firebase\JWT\Key;

class JwtHelper
{
    /**
     * createToken untuk membuat token jwt
     * @param User $user data user
     * @return string token jwt
     */
    public static function createToken(User $user): string
    {
        $payload = [
            'iss' => 'buku-telefon',
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24 * 7),
            'uid' => $user->id,
            'username' => $user->username
        ];

        return JWT::encode($payload, $_ENV['JWT_SECRET_KEY'], 'HS256');
    }

    /**
     * verifyToken untuk verifikasi token
     * @param string $token
     * @return bool
     */
    public static function verifyToken(string $token): bool
    {
        try {
            $valid = JWT::decode($token, new Key($_ENV['JWT_SECRET_KEY'], 'HS256'));

            if ($valid) {
                return true;
            } else {
                return false;
            }
        } catch (ExpiredException) {
            return false;
        } catch (Exception) {
            return false;
        }
    }    

    /**
     * getUserIdFromToken untuk mendapatkan uid dari token
     * @param string $token
     * @return ?int
     */
    public static function getUserIdFromToken(string $token): ?int
    {
        try {
            $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET_KEY'], 'HS256'));

            return isset($decoded->uid) ? (int)$decoded->uid : null;
        } catch (ExpiredException) {
            return false;
        } catch (Exception) {
            return false;
        }
    }

    /**
     * getUserUsernameFromToken untuk mendapatkan username dari token
     * @param string $token
     * @return ?string
     */
    public static function getUserUsernameFromToken(string $token): ?string
    {
        try {
            $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET_KEY'], 'HS256'));

            return isset($decoded->username) ? $decoded->username : null;
        } catch (ExpiredException) {
            return false;
        } catch (Exception) {
            return false;
        }
    }
}