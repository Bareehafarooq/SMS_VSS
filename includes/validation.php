<?php

declare(strict_types=1);

function validate_required(array &$errors, string $field, ?string $value, string $message): void
{
    if (normalize_string($value) === '') {
        $errors[$field] = $message;
    }
}

function validate_email(array &$errors, string $field, ?string $value, string $message): void
{
    $value = nullable_string($value);
    if ($value !== null && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
        $errors[$field] = $message;
    }
}

function validate_phone(array &$errors, string $field, ?string $value, string $message): void
{
    $value = nullable_string($value);
    if ($value !== null && !preg_match('/^[0-9+\-\s]{7,20}$/', $value)) {
        $errors[$field] = $message;
    }
}

function validate_date(array &$errors, string $field, ?string $value, string $message): void
{
    $value = nullable_string($value);
    if ($value === null) {
        return;
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        $errors[$field] = $message;
    }
}

function validate_in(array &$errors, string $field, ?string $value, array $allowedValues, string $message): void
{
    $value = normalize_string($value);

    if ($value !== '' && !in_array($value, $allowedValues, true)) {
        $errors[$field] = $message;
    }
}

function validate_numeric_range(array &$errors, string $field, mixed $value, float $min, float $max, string $message): void
{
    if ($value === '' || $value === null) {
        return;
    }

    if (!is_numeric($value)) {
        $errors[$field] = $message;
        return;
    }

    $numericValue = (float) $value;

    if ($numericValue < $min || $numericValue > $max) {
        $errors[$field] = $message;
    }
}
