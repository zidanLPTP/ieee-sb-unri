<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validasi URL aman sesuai OWASP: hanya mengizinkan skema http/https
 * dan menolak skema berbahaya seperti javascript:, data:, atau vbscript:.
 */
class UrlAman implements ValidationRule
{
    public function __construct(
        private readonly ?string $hostWajib = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Tautan harus berupa alamat URL yang valid.');

            return;
        }

        $url = trim($value);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            $fail('Format tautan URL tidak valid.');

            return;
        }

        $komponen = parse_url($url);
        if ($komponen === false || empty($komponen['scheme']) || empty($komponen['host'])) {
            $fail('Tautan harus menyertakan protokol http:// atau https:// serta nama host yang valid.');

            return;
        }

        $skema = strtolower($komponen['scheme']);
        if (! in_array($skema, ['http', 'https'], true)) {
            $fail('Tautan hanya boleh menggunakan protokol http:// atau https://.');

            return;
        }

        if ($this->hostWajib !== null) {
            $host = strtolower($komponen['host']);
            $target = strtolower($this->hostWajib);

            if ($host !== $target && ! str_ends_with($host, ".{$target}")) {
                $fail("Tautan harus mengarah ke domain {$this->hostWajib}.");
            }
        }
    }
}
