<?php

namespace App\User\Presentation\Request;

use App\Shared\Application\Validator;

abstract class FormRequest
{
    protected Validator $validator;
    protected array $errors = [];

    public function __construct()
    {
        $this->validator = new Validator();
    }

    abstract public function rules(): array;

    public function validate(array $data): bool
    {
        $result = $this->validator->validate($data, $this->rules());

        if (!$result) {
            $this->errors = $this->validator->errors();
        }

        return $result;
    }

    public function errors(): array
    {
        return $this->errors;
    }
}

?>
