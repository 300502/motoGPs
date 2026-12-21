<?php

namespace RiderCore;

use RuntimeException;

class Security
{
    private const CIPHER = 'aes-256-gcm';
    private const TAG_LENGTH = 16;

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    private static function getEncryptionKey(): string
    {
        $appKey = $_ENV['APP_KEY'] ?? getenv('APP_KEY') ?: '';
        if ($appKey === '') {
            throw new RuntimeException('APP_KEY is not configured in environment.');
        }

        return hash('sha256', $appKey, true);
    }

    public static function encrypt(string $plainText): string
    {
        $key = self::getEncryptionKey();
        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        $iv = random_bytes($ivLength);
        $tag = '';

        $encrypted = openssl_encrypt(
            $plainText,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            self::TAG_LENGTH
        );

        if ($encrypted === false) {
            throw new RuntimeException('Encryption failed.');
        }

        return base64_encode($iv . $tag . $encrypted);
    }

    public static function decrypt(string $cipherText): ?string
    {
        $key = self::getEncryptionKey();
        $decoded = base64_decode($cipherText, true);
        if ($decoded === false) {
            return null;
        }

        $ivLength = openssl_cipher_iv_length(self::CIPHER);
        if (strlen($decoded) < $ivLength + self::TAG_LENGTH) {
            return null;
        }

        $iv = substr($decoded, 0, $ivLength);
        $tag = substr($decoded, $ivLength, self::TAG_LENGTH);
        $encryptedData = substr($decoded, $ivLength + self::TAG_LENGTH);

        $decrypted = openssl_decrypt(
            $encryptedData,
            self::CIPHER,
            $key,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        return $decrypted !== false ? $decrypted : null;
    }

    public static function generateToken(int $length = 16): string
    {
        $length = max(1, $length);
        $bytes = (int) ceil($length / 2);
        return substr(strtoupper(bin2hex(random_bytes($bytes))), 0, $length);
    }
}