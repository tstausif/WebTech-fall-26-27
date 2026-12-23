<?php
/** Thrown when input is wrong. api.php sends the messages back as JSON. */
class ValidationError extends Exception
{
    public function __construct(public array $errors)
    {
        parent::__construct('Invalid input');
    }
}

/** Reads fields and collects one error per field. Call check() before using the values. */
class Validator
{
    // [lowest, highest]. The forms use the same numbers.
    public const HEIGHT_CM = [80, 250];
    public const WEIGHT_KG = [20, 400];

    private array $errors = [];

    public function __construct(private array $source)
    {
    }

    /** The field exactly as sent, or "" when it is missing or not valid text. */
    public function raw(string $name): string
    {
        $value = $this->source[$name] ?? '';
        return is_string($value) && mb_check_encoding($value, 'UTF-8') ? $value : '';
    }

    public function text(string $name, string $label, int $min, int $max): string
    {
        $value = trim($this->raw($name));
        $length = mb_strlen($value);
        if ($length < $min || $length > $max) {
            $this->fail($name, "$label must be $min to $max characters");
        }
        return $value;
    }

    public function int(string $name, string $label, int $min, int $max): int
    {
        $value = trim($this->raw($name));
        if (!preg_match('/^\d{1,9}$/', $value) || (int) $value < $min || (int) $value > $max) {
            $this->fail($name, "$label must be a whole number from $min to $max");
        }
        return (int) $value;
    }

    /** A number with at most one digit after the point, e.g. 68.5 */
    public function decimal(string $name, string $label, int $min, int $max): float
    {
        $value = trim($this->raw($name));
        if (!preg_match('/^\d{1,4}(\.\d)?$/', $value) || (float) $value < $min || (float) $value > $max) {
            $this->fail($name, "$label must be a number from $min to $max");
        }
        return (float) $value;
    }

    public function height(): int
    {
        return $this->int('height', 'Height', ...self::HEIGHT_CM);
    }

    public function weight(): float
    {
        return $this->decimal('weight', 'Weight', ...self::WEIGHT_KG);
    }

    public function choice(string $name, string $label, array $allowed): string
    {
        $value = $this->raw($name);
        if (!in_array($value, $allowed, true)) {
            $this->fail($name, "Please select $label");
        }
        return $value;
    }

    /** Several ticked boxes, at least one. */
    public function choices(string $name, string $label, array $allowed): array
    {
        $values = $this->source[$name] ?? [];
        $values = is_array($values) ? array_values(array_unique($values, SORT_REGULAR)) : [];
        $wrong = array_filter($values, fn($value) => !in_array($value, $allowed, true));
        if (!$values || $wrong) {
            $this->fail($name, "Select at least one $label");
        }
        return $values;
    }

    /** Ids of ticked table rows. */
    public function ids(string $name = 'ids'): array
    {
        $values = $this->source[$name] ?? [];
        $values = is_array($values) ? array_values($values) : [];
        $wrong = array_filter($values, fn($value) => !is_string($value) || !preg_match('/^\d{1,9}$/', $value));
        if (!$values || $wrong) {
            $this->fail($name, 'Select at least one row');
            return [];
        }
        return array_map('intval', $values);
    }

    public function email(string $name): string
    {
        $value = mb_strtolower(trim($this->raw($name)));
        if (strlen($value) > 150 || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->fail($name, 'Please enter a valid email');
        }
        return $value;
    }

    /** bcrypt only reads the first 72 bytes, so longer passwords are refused. */
    public function newPassword(string $name, string $confirmName): string
    {
        $value = $this->raw($name);
        if (strlen($value) < 6 || strlen($value) > 72) {
            $this->fail($name, 'Password must be 6 to 72 characters');
        }
        if ($value !== $this->raw($confirmName)) {
            $this->fail($confirmName, 'Password does not match');
        }
        return $value;
    }

    /** A real date (YYYY-MM-DD) that is not in the future. */
    public function pastDate(string $name, string $label): string
    {
        $value = $this->raw($name);
        $isDate = preg_match('/^(\d{4})-(\d\d)-(\d\d)$/D', $value, $part) && checkdate((int) $part[2], (int) $part[3], (int) $part[1]);
        if (!$isDate || $value < '2000-01-01' || $value > today()) {
            $this->fail($name, "$label must be a valid date, not in the future");
        }
        return $value;
    }

    public function fail(string $name, string $message): void
    {
        $this->errors[$name] ??= $message;
    }

    public function check(): void
    {
        if ($this->errors) {
            throw new ValidationError($this->errors);
        }
    }
}
