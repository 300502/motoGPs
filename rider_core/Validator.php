<?php

namespace RiderCore;

use Illuminate\Database\Capsule\Manager as DB;

class Validator
{
    private array $errors = [];

    /**
     * Valida un conjunto de datos contra reglas declarativas.
     * Retorna array asociativo con errores o array vacío si pasa.
     */
    public function validate(array $data, array $rules): array
    {
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $ruleList = is_array($ruleString) ? $ruleString : explode('|', $ruleString);
            $value = $data[$field] ?? null;

            foreach ($ruleList as $rule) {
                $param = null;
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                }

                $this->applyRule($field, $value, $rule, $param, $data);

                // Si ya falló una regla para este campo, pasar al siguiente campo
                if (isset($this->errors[$field])) {
                    break;
                }
            }
        }

        return $this->errors;
    }

    private function applyRule(string $field, mixed $value, string $rule, ?string $param, array $allData): void
    {
        $trimmed = is_string($value) ? trim($value) : $value;

        switch ($rule) {
            case 'required':
                if ($trimmed === null || $trimmed === '' || (is_array($trimmed) && empty($trimmed))) {
                    $this->addError($field, "El campo '{$field}' es obligatorio.");
                }
                break;

            case 'email':
                if (!empty($trimmed) && !filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "El correo electrónico no es válido.");
                }
                break;

            case 'min':
                $min = (int)$param;
                if (!empty($trimmed) && mb_strlen((string)$trimmed) < $min) {
                    $this->addError($field, "El campo '{$field}' debe tener al menos {$min} caracteres.");
                }
                break;

            case 'max':
                $max = (int)$param;
                if (!empty($trimmed) && mb_strlen((string)$trimmed) > $max) {
                    $this->addError($field, "El campo '{$field}' no debe superar {$max} caracteres.");
                }
                break;

            case 'numeric':
                if (!empty($trimmed) && !ctype_digit((string)$trimmed)) {
                    $this->addError($field, "El campo '{$field}' debe contener solo números.");
                }
                break;

            case 'digits':
                $exact = (int)$param;
                if (!empty($trimmed) && (!ctype_digit((string)$trimmed) || strlen((string)$trimmed) !== $exact)) {
                    $this->addError($field, "El campo '{$field}' debe tener exactamente {$exact} dígitos numéricos.");
                }
                break;

            case 'same':
                $otherField = $param;
                $otherVal = $allData[$otherField] ?? null;
                if ($value !== $otherVal) {
                    $this->addError($field, "El campo '{$field}' no coincide con '{$otherField}'.");
                }
                break;

            case 'unique':
                // unique:tabla,columna
                if (!empty($trimmed) && $param) {
                    $parts = explode(',', $param);
                    $table = $parts[0] ?? '';
                    $column = $parts[1] ?? $field;

                    if ($table && $column) {
                        $exists = DB::table($table)->where($column, $trimmed)->exists();
                        if ($exists) {
                            $this->addError($field, "El valor ingresado ya está registrado.");
                        }
                    }
                }
                break;
        }
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }
}
