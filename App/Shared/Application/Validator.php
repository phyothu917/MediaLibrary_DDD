<?php

namespace App\Shared\Application;

class Validator
{
    private array $errors = [];

    public function validate(array $data, array $rules): bool
    {
        $this->reset();

        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;

            // REQUIRED
            if (
                ($ruleSet['required'] ?? false) &&
                trim((string) $value) === ''
            ) {
                $this->errors[$field][] = "$field is required";
                continue;
            }

            // MIN LENGTH
            if (!empty($ruleSet['min']) && strlen($value) < $ruleSet['min']) {
                $this->errors[
                    $field
                ][] = "$field must be at least {$ruleSet['min']} characters";
            }

            // MAX LENGTH
            if (!empty($ruleSet['max']) && strlen($value) > $ruleSet['max']) {
                $this->errors[
                    $field
                ][] = "$field must not exceed {$ruleSet['max']} characters";
            }

            // EMAIL
            if (
                !empty($ruleSet['email']) &&
                !filter_var($value, FILTER_VALIDATE_EMAIL)
            ) {
                $this->errors[$field][] = "$field must be a valid email";
            }

            // STRONG PASSWORD
            if (!empty($ruleSet['strong'])) {
                $strong =
                    preg_match('/[A-Z]/', $value) &&
                    preg_match('/[a-z]/', $value) &&
                    preg_match('/[0-9]/', $value);

                if (!$strong) {
                    $this->errors[
                        $field
                    ][] = "$field must contain uppercase, lowercase and number";
                }
            }

            // MATCH FIELD
            if (!empty($ruleSet['match'])) {
                $otherField = $ruleSet['match'];

                $value1 = trim((string) ($data[$otherField] ?? ''));
                $value2 = trim((string) $value);

                if ($value1 === '' || $value1 !== $value2) {
                    $this->errors[
                        $field
                    ][] = "$field does not match $otherField";
                }
            }
        }

        return empty($this->errors);
    }

    public function reset(): void
    {
        $this->errors = [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
?>
