<?php
/**
 * Server-Side Validator Helper
 * Elmwood International School
 */

declare(strict_types=1);

namespace App\Helpers;

class Validator
{
    private array $data;
    private array $errors = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data, array $rules): self
    {
        $validator = new self($data);
        $validator->validate($rules);
        return $validator;
    }

    public function validate(array $rules): void
    {
        foreach ($rules as $field => $ruleString) {
            $value = $this->data[$field] ?? null;
            $ruleList = explode('|', $ruleString);

            foreach ($ruleList as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                $method = 'validate' . ucfirst($rule);
                if (method_exists($this, $method)) {
                    $this->$method($field, $value, $params);
                }
            }
        }
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(?string $field = null): ?string
    {
        if ($field) {
            return $this->errors[$field][0] ?? null;
        }

        foreach ($this->errors as $fieldErrors) {
            return $fieldErrors[0] ?? null;
        }

        return null;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    private function validateRequired(string $field, mixed $value, array $params): void
    {
        if ($value === null || (is_string($value) && trim($value) === '') || (is_array($value) && empty($value))) {
            $name = ucwords(str_replace('_', ' ', $field));
            $this->addError($field, "{$name} is required.");
        }
    }

    private function validateEmail(string $field, mixed $value, array $params): void
    {
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->addError($field, "Please enter a valid email address.");
        }
    }

    private function validateMin(string $field, mixed $value, array $params): void
    {
        $min = (int)($params[0] ?? 0);
        if (!empty($value) && strlen((string)$value) < $min) {
            $name = ucwords(str_replace('_', ' ', $field));
            $this->addError($field, "{$name} must be at least {$min} characters.");
        }
    }

    private function validateMax(string $field, mixed $value, array $params): void
    {
        $max = (int)($params[0] ?? 255);
        if (!empty($value) && strlen((string)$value) > $max) {
            $name = ucwords(str_replace('_', ' ', $field));
            $this->addError($field, "{$name} cannot exceed {$max} characters.");
        }
    }

    private function validateNumeric(string $field, mixed $value, array $params): void
    {
        if (!empty($value) && !is_numeric($value)) {
            $name = ucwords(str_replace('_', ' ', $field));
            $this->addError($field, "{$name} must be a number.");
        }
    }

    private function validateSame(string $field, mixed $value, array $params): void
    {
        $otherField = $params[0] ?? '';
        $otherVal = $this->data[$otherField] ?? null;
        if ($value !== $otherVal) {
            $name = ucwords(str_replace('_', ' ', $field));
            $otherName = ucwords(str_replace('_', ' ', $otherField));
            $this->addError($field, "{$name} must match {$otherName}.");
        }
    }

    private function validateIn(string $field, mixed $value, array $params): void
    {
        if (!empty($value) && !in_array($value, $params, true)) {
            $this->addError($field, "Invalid selection provided.");
        }
    }

    private function validateUnique(string $field, mixed $value, array $params): void
    {
        if (empty($value)) {
            return;
        }

        $table = $params[0] ?? '';
        $column = $params[1] ?? $field;
        $exceptId = $params[2] ?? null;

        if (!$table) {
            return;
        }

        $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = ?";
        $binds = [$value];

        if ($exceptId !== null && $exceptId !== '') {
            $sql .= " AND id != ?";
            $binds[] = $exceptId;
        }

        $count = (int)Database::fetchColumn($sql, $binds);
        if ($count > 0) {
            $name = ucwords(str_replace('_', ' ', $field));
            $this->addError($field, "{$name} has already been registered.");
        }
    }
}
