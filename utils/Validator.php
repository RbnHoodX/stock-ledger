<?php

declare(strict_types=1);

class Validator
{
    public static function nonEmptyString(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException("$field must not be empty");
        }
    }

    public static function positiveInt(int $value, string $field): void
    {
        if ($value <= 0) {
            throw new InvalidArgumentException("$field must be positive");
        }
    }

    public static function validKind(string $kind): void
    {
        $allowed = ['supply', 'demand', 'transit', 'waste'];
        if (!in_array($kind, $allowed, true)) {
            throw new InvalidArgumentException("kind must be one of: " . implode(', ', $allowed));
        }
    }
}
