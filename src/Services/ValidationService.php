<?php

namespace App\Services;

class ValidationService
{
    protected array $errors = [];
    protected array $data = [];

    /**
     * Validar datos
     */
    public function validate(array $data, array $rules): bool
    {
        $this->data = $data;
        $this->errors = [];

        foreach ($rules as $field => $ruleString) {
            $rulesArray = explode('|', $ruleString);
            
            foreach ($rulesArray as $rule) {
                $this->applyRule($field, $rule);
            }
        }

        return empty($this->errors);
    }

    /**
     * Aplicar una regla de validación
     */
    protected function applyRule(string $field, string $rule): void
    {
        $value = $this->data[$field] ?? null;
        
        // Separar regla de parámetros (ej: min:5)
        $parts = explode(':', $rule);
        $ruleName = $parts[0];
        $params = $parts[1] ?? null;

        switch ($ruleName) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->addError($field, "El campo {$field} es obligatorio.");
                }
                break;

            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "El campo {$field} debe ser un email válido.");
                }
                break;

            case 'min':
                if ($value && strlen($value) < (int)$params) {
                    $this->addError($field, "El campo {$field} debe tener al menos {$params} caracteres.");
                }
                break;

            case 'max':
                if ($value && strlen($value) > (int)$params) {
                    $this->addError($field, "El campo {$field} no puede superar {$params} caracteres.");
                }
                break;

            case 'confirmed':
                $confirmField = $field . '_confirmation';
                if ($value !== ($this->data[$confirmField] ?? null)) {
                    $this->addError($field, "La confirmación de {$field} no coincide.");
                }
                break;

            case 'unique':
                // Formato: unique:tabla,columna
                [$table, $column] = explode(',', $params);
                if ($this->exists($table, $column, $value)) {
                    $this->addError($field, "El {$field} ya está en uso.");
                }
                break;

            case 'password':
                if ($value && !$this->isStrongPassword($value)) {
                    $this->addError($field, "La contraseña debe tener al menos 8 caracteres, una mayúscula, un número y un carácter especial.");
                }
                break;
        }
    }

    /**
     * Añadir error
     */
    protected function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    /**
     * Obtener errores
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Verificar si un valor existe en la base de datos
     */
    protected function exists(string $table, string $column, mixed $value): bool
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM {$table} WHERE {$column} = :value");
        $stmt->bindValue(':value', $value);
        $stmt->execute();
        
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Validar contraseña fuerte
     */
    protected function isStrongPassword(string $password): bool
    {
        return strlen($password) >= 8 
            && preg_match('/[A-Z]/', $password)  // Al menos una mayúscula
            && preg_match('/[0-9]/', $password)  // Al menos un número
            && preg_match('/[^A-Za-z0-9]/', $password); // Al menos un carácter especial
    }
}