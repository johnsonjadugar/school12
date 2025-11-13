<?php
/**
 * Validator Class
 *
 * Handles data validation with comprehensive rules and error handling
 * Supports custom validation rules and sanitization
 *
 * @version 1.0.0
 */

class Validator
{
    private $data;
    private $rules;
    private $errors = [];
    private $customMessages = [];
    private $customRules = [];

    /**
     * Constructor
     */
    public function __construct($data = [], $rules = [])
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    /**
     * Set validation data
     */
    public function setData($data)
    {
        $this->data = $data;
        return $this;
    }

    /**
     * Set validation rules
     */
    public function setRules($rules)
    {
        $this->rules = $rules;
        return $this;
    }

    /**
     * Set custom error messages
     */
    public function setMessages($messages)
    {
        $this->customMessages = $messages;
        return $this;
    }

    /**
     * Add custom validation rule
     */
    public function addRule($name, $callback)
    {
        $this->customRules[$name] = $callback;
        return $this;
    }

    /**
     * Validate data against rules
     */
    public function validate()
    {
        $this->errors = [];

        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                $rule = trim($rule);
                $value = $this->getFieldValue($field);

                if (!$this->validateRule($field, $rule, $value)) {
                    break; // Stop validating this field if one rule fails
                }
            }
        }

        return empty($this->errors);
    }

    /**
     * Get field value from data array
     */
    private function getFieldValue($field)
    {
        return $this->data[$field] ?? null;
    }

    /**
     * Validate individual rule
     */
    private function validateRule($field, $rule, $value)
    {
        // Parse rule parameters
        $params = [];
        if (strpos($rule, ':') !== false) {
            list($rule, $paramString) = explode(':', $rule, 2);
            $params = explode(',', $paramString);
        }

        $method = 'validate' . ucfirst($rule);

        if (method_exists($this, $method)) {
            $result = $this->$method($field, $value, $params);
        } elseif (isset($this->customRules[$rule])) {
            $result = call_user_func($this->customRules[$rule], $field, $value, $params);
        } else {
            throw new Exception("Validation rule '$rule' does not exist");
        }

        if (!$result) {
            $this->addError($field, $rule, $params);
        }

        return $result;
    }

    /**
     * Add validation error
     */
    private function addError($field, $rule, $params = [])
    {
        $message = $this->getErrorMessage($field, $rule, $params);
        $this->errors[$field][] = $message;
    }

    /**
     * Get error message for rule
     */
    private function getErrorMessage($field, $rule, $params = [])
    {
        // Check custom messages first
        $key = $field . '.' . $rule;
        if (isset($this->customMessages[$key])) {
            return $this->customMessages[$key];
        }

        // Default messages
        $messages = [
            'required' => 'The :field field is required',
            'email' => 'The :field field must be a valid email address',
            'min' => 'The :field field must be at least :param characters',
            'max' => 'The :field field must not exceed :param characters',
            'numeric' => 'The :field field must be a number',
            'integer' => 'The :field field must be an integer',
            'alpha' => 'The :field field must contain only letters',
            'alphanum' => 'The :field field must contain only letters and numbers',
            'url' => 'The :field field must be a valid URL',
            'date' => 'The :field field must be a valid date',
            'before' => 'The :field field must be before :param',
            'after' => 'The :field field must be after :param',
            'in' => 'The :field field must be one of: :param',
            'unique' => 'The :field field must be unique',
            'exists' => 'The :field field does not exist',
            'confirmed' => 'The :field field confirmation does not match',
            'regex' => 'The :field field format is invalid'
        ];

        $message = $messages[$rule] ?? "The :field field is invalid";

        // Replace placeholders
        $message = str_replace(':field', ucfirst(str_replace('_', ' ', $field)), $message);
        $message = str_replace(':param', implode(', ', $params), $message);

        return $message;
    }

    /**
     * Get all validation errors
     */
    public function getErrors()
    {
        return $this->errors;
    }

    /**
     * Get errors for specific field
     */
    public function getFieldErrors($field)
    {
        return $this->errors[$field] ?? [];
    }

    /**
     * Get first error for specific field
     */
    public function getFirstError($field)
    {
        $errors = $this->getFieldErrors($field);
        return !empty($errors) ? $errors[0] : null;
    }

    /**
     * Check if field has errors
     */
    public function hasErrors($field = null)
    {
        if ($field === null) {
            return !empty($this->errors);
        }
        return isset($this->errors[$field]);
    }

    /**
     * Get validated data (only fields that passed validation)
     */
    public function getValidatedData()
    {
        $validated = [];
        foreach ($this->rules as $field => $rule) {
            if (!isset($this->errors[$field])) {
                $validated[$field] = $this->getFieldValue($field);
            }
        }
        return $validated;
    }

    // ===========================================
    // VALIDATION RULES
    // ===========================================

    /**
     * Required validation
     */
    private function validateRequired($field, $value, $params)
    {
        return !is_null($value) && $value !== '' && (!is_array($value) || !empty($value));
    }

    /**
     * Email validation
     */
    private function validateEmail($field, $value, $params)
    {
        return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Minimum length validation
     */
    private function validateMin($field, $value, $params)
    {
        $min = (int) $params[0];
        return strlen((string) $value) >= $min;
    }

    /**
     * Maximum length validation
     */
    private function validateMax($field, $value, $params)
    {
        $max = (int) $params[0];
        return strlen((string) $value) <= $max;
    }

    /**
     * Numeric validation
     */
    private function validateNumeric($field, $value, $params)
    {
        return is_numeric($value);
    }

    /**
     * Integer validation
     */
    private function validateInteger($field, $value, $params)
    {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    /**
     * Alpha validation (letters only)
     */
    private function validateAlpha($field, $value, $params)
    {
        return ctype_alpha((string) $value);
    }

    /**
     * Alphanumeric validation
     */
    private function validateAlphanum($field, $value, $params)
    {
        return ctype_alnum((string) $value);
    }

    /**
     * URL validation
     */
    private function validateUrl($field, $value, $params)
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Date validation
     */
    private function validateDate($field, $value, $params)
    {
        return strtotime($value) !== false;
    }

    /**
     * Date before validation
     */
    private function validateBefore($field, $value, $params)
    {
        $date = $params[0];
        return strtotime($value) < strtotime($date);
    }

    /**
     * Date after validation
     */
    private function validateAfter($field, $value, $params)
    {
        $date = $params[0];
        return strtotime($value) > strtotime($date);
    }

    /**
     * In array validation
     */
    private function validateIn($field, $value, $params)
    {
        return in_array($value, $params);
    }

    /**
     * Unique validation (database check)
     */
    private function validateUnique($field, $value, $params)
    {
        if (empty($params)) return false;

        $table = $params[0];
        $column = $params[1] ?? $field;

        $db = Database::getInstance();
        $result = $db->query("SELECT COUNT(*) as count FROM $table WHERE $column = ?")
                    ->bind(1, $value)
                    ->single();

        return $result['count'] == 0;
    }

    /**
     * Exists validation (database check)
     */
    private function validateExists($field, $value, $params)
    {
        if (empty($params)) return false;

        $table = $params[0];
        $column = $params[1] ?? $field;

        $db = Database::getInstance();
        $result = $db->query("SELECT COUNT(*) as count FROM $table WHERE $column = ?")
                    ->bind(1, $value)
                    ->single();

        return $result['count'] > 0;
    }

    /**
     * Confirmed validation (password confirmation)
     */
    private function validateConfirmed($field, $value, $params)
    {
        $confirmField = $field . '_confirmation';
        $confirmValue = $this->getFieldValue($confirmField);
        return $value === $confirmValue;
    }

    /**
     * Regex validation
     */
    private function validateRegex($field, $value, $params)
    {
        $pattern = $params[0];
        return preg_match($pattern, $value);
    }

    /**
     * File validation
     */
    private function validateFile($field, $value, $params)
    {
        if (!isset($_FILES[$field])) return false;

        $file = $_FILES[$field];
        $allowedTypes = $params;

        // Check if file was uploaded successfully
        if ($file['error'] !== UPLOAD_ERR_OK) return false;

        // Check file type
        if (!empty($allowedTypes)) {
            $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($fileType, $allowedTypes)) return false;
        }

        return true;
    }

    /**
     * Image validation
     */
    private function validateImage($field, $value, $params)
    {
        return $this->validateFile($field, $value, ['jpg', 'jpeg', 'png', 'gif']);
    }

    /**
     * Size validation (for files)
     */
    private function validateSize($field, $value, $params)
    {
        if (!isset($_FILES[$field])) return false;

        $file = $_FILES[$field];
        $maxSize = (int) $params[0] * 1024; // Convert KB to bytes

        return $file['size'] <= $maxSize;
    }
}