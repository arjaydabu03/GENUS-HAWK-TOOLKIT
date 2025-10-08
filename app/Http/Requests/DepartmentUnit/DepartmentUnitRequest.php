<?php

namespace App\Http\Requests\DepartmentUnit;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentUnitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            "code" => [
                "required",
                "string",
                $this->route()->department_unit
                    ? "unique:department_unit,code," .
                        $this->route()->department_unit
                    : "unique:department_unit,code",
            ],
            "department_id" => "exists:department,id,deleted_at,NULL",
        ];
    }
}
