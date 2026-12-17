<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BookTitle implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // шукаємо хоча б одну літеру або цифру, тому «1984» підходить, а «!!!» — ні
        if (! preg_match('/[\p{L}\p{N}]/u', $value)) {
            $fail('Назва має містити хоча б одну літеру або цифру.');
        }
    }
}
