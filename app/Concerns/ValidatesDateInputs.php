<?php

namespace App\Concerns;

use Illuminate\Validation\ValidationException;

trait ValidatesDateInputs
{
    /**
     * Ensure configured datetime inputs are not submitted as empty strings.
     */
    protected function guardDateInputs(?string $field = null): void
    {
        $fields = $this->dateInputFields ?? [];

        if (empty($fields)) {
            return;
        }

        $message = 'Invalid datetime provided. Please correct it.';

        if ($field !== null) {
            if (! in_array($field, $fields, true)) {
                return;
            }

            if (property_exists($this, $field) && $this->{$field} === '') {
                $this->addError($field, $message);

                throw ValidationException::withMessages([
                    $field => $message,
                ]);
            }

            return;
        }

        $errors = [];

        foreach ($fields as $name) {
            if (! property_exists($this, $name)) {
                continue;
            }

            if ($this->{$name} === '') {
                $errors[$name] = $message;
            }
        }

        if (! empty($errors)) {
            foreach ($errors as $name => $errorMessage) {
                $this->addError($name, $errorMessage);
            }

            flash()->error($message);

            throw ValidationException::withMessages($errors);
        }
    }

    public function validate($rules = [], $messages = [], $attributes = [])
    {
        $this->guardDateInputs();

        return parent::validate((empty($rules) ? $this->rules() : $rules), $messages, $attributes);
    }

    public function validateOnly($field, $rules = null, $messages = [], $attributes = [], $dataOverrides = [])
    {
        $this->guardDateInputs($field);

        return parent::validateOnly($field, (empty($rules) ? $this->rules() : $rules), $messages, $attributes, $dataOverrides);
    }
}
