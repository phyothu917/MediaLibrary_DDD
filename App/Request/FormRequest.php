<?php

namespace App\Request;

use App\Validation\Validator;

abstract class FormRequest
{
    protected Validator $validator;

    public function __construct()
    {
        $this->validator = new Validator();
    }

    // Every child request MUST define rules
    abstract public function rules(): array;

    // Validate request data
    public function validate(array $data): bool
    {
        $result = $this->validator->validate($data, $this->rules());

        if (!$result) {
            $this->errors = $this->validator->errors();
        }

        return $result;
    }

    // Return validation errors
    public function errors(): array
    {
        return $this->validator->errors();
    }

}
?>
