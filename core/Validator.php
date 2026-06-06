<?php

namespace App\core;

class Validator {
    private array $errors = [];

    private function __construct(private array $data, private array $rules) {}

    public static function make(array $data, array $rules): self {
        $v = new self($data, $rules);
        $v->validate();
        return $v;
    }

    private function validate(): void {
        foreach ($this->rules as $field => $ruleStr) {
            $rules = explode('|', $ruleStr);
            $value = $this->data[$field] ?? null;
            foreach ($rules as $rule) {
                $this->applyRule($field, $value, $rule);
            }
        }
    }

    private function applyRule(string $field, mixed $value, string $rule): void {
        [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);
        switch ($name) {
            case 'required':
                if ($value === null || $value === '') {
                    $this->errors[$field][] = "Field $field wajib diisi.";
                }
                break;
            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field][] = "Format email tidak valid.";
                }
                break;
            case 'min':
                if ($value !== null && strlen((string)$value) < (int)$param) {
                    $this->errors[$field][] = "Field $field minimal $param karakter.";
                }
                break;
            case 'max':
                if ($value !== null && strlen((string)$value) > (int)$param) {
                    $this->errors[$field][] = "Field $field maksimal $param karakter.";
                }
                break;
            case 'numeric':
                if ($value !== null && $value !== '' && !is_numeric($value)) {
                    $this->errors[$field][] = "Field $field harus berupa angka.";
                }
                break;
            case 'regex':
                if ($value && !preg_match($param, (string)$value)) {
                    $this->errors[$field][] = "Format field $field tidak valid.";
                }
                break;
        }
    }

    public function fails(): bool {
        return !empty($this->errors);
    }

    public function errors(): array {
        return $this->errors;
    }
}
