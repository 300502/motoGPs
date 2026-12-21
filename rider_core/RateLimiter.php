<?php

namespace RiderCore;

class RateLimiter
{
    private static function getStorageDir(): string
    {
        $dir = App::$ROOT_DIR . '/storage/ratelimit';
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        return $dir;
    }

    public static function check(string $key, int $maxAttempts = 5, int $decaySeconds = 60): bool
    {
        $file = self::getStorageDir() . '/' . hash('sha256', $key) . '.json';
        $now = time();

        $fp = fopen($file, 'c+');
        if ($fp === false) {
            return false;
        }

        try {
            if (!flock($fp, LOCK_EX)) {
                return false;
            }

            $contents = stream_get_contents($fp);
            $data = $contents !== false && $contents !== '' ? (json_decode($contents, true) ?? []) : [];

            if ($now > ($data['reset_at'] ?? 0)) {
                $data = ['attempts' => 1, 'reset_at' => $now + $decaySeconds];
            } else {
                $data['attempts'] = ($data['attempts'] ?? 0) + 1;
            }

            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, (string) json_encode($data));
            fflush($fp);
            flock($fp, LOCK_UN);

            return $data['attempts'] <= $maxAttempts;
        } finally {
            fclose($fp);
        }
    }

    public static function clear(string $key): void
    {
        $file = self::getStorageDir() . '/' . hash('sha256', $key) . '.json';
        if (file_exists($file)) {
            unlink($file);
        }
    }
}
