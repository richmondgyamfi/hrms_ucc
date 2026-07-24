<?php

namespace App\Auth;

use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Hashing\BcryptHasher;
use Illuminate\Support\Str;

/**
 * Verifies passwords in any of the three formats the legacy `user` table holds — bcrypt (1.2%),
 * unsalted MD5 (8%), and plaintext (90.8%) — while only ever producing bcrypt for new passwords.
 *
 * A stored password that is not already bcrypt is reported by needsRehash(), which the login
 * flow uses to force the owner to set a fresh (bcrypt) password. Comparisons are constant-time.
 */
class LegacyHasher implements Hasher
{
    private const BCRYPT_PREFIXES = ['$2y$', '$2a$', '$2b$'];

    public function __construct(private readonly BcryptHasher $bcrypt = new BcryptHasher) {}

    /**
     * Always hash new passwords with bcrypt. The legacy formats are accepted on the way in, never
     * created on the way out.
     *
     * @param  array<string, mixed>  $options
     */
    public function make($value, array $options = []): string
    {
        return $this->bcrypt->make($value, $options);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function check($value, $hashedValue = null, array $options = []): bool
    {
        if ($hashedValue === null || $hashedValue === '') {
            return false;
        }

        return match ($this->format($hashedValue)) {
            'bcrypt' => $this->bcrypt->check($value, $hashedValue, $options),
            'md5' => hash_equals(strtolower($hashedValue), md5($value)),
            default => hash_equals($hashedValue, $value),
        };
    }

    /**
     * True for anything not already bcrypt, so the login flow can force an upgrade. Also true for
     * bcrypt whose cost has drifted from configuration.
     *
     * @param  array<string, mixed>  $options
     */
    public function needsRehash($hashedValue, array $options = []): bool
    {
        if ($this->format($hashedValue) !== 'bcrypt') {
            return true;
        }

        return $this->bcrypt->needsRehash($hashedValue, $options);
    }

    /**
     * @return array{algo: string|int|null, algoName: string, options: array<string, mixed>}
     */
    public function info($hashedValue): array
    {
        $format = $this->format($hashedValue);

        if ($format === 'bcrypt') {
            return $this->bcrypt->info($hashedValue);
        }

        return ['algo' => null, 'algoName' => $format, 'options' => []];
    }

    /**
     * Whether the stored value is already a bcrypt hash — the "safe" state a login upgrade aims for.
     */
    public function isBcrypt(?string $hashedValue): bool
    {
        return $hashedValue !== null && $this->format($hashedValue) === 'bcrypt';
    }

    private function format(string $hashedValue): string
    {
        if (Str::startsWith($hashedValue, self::BCRYPT_PREFIXES)) {
            return 'bcrypt';
        }

        if (preg_match('/^[a-f0-9]{32}$/i', $hashedValue) === 1) {
            return 'md5';
        }

        return 'plaintext';
    }
}
