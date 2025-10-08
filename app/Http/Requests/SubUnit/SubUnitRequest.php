<?php

namespace App\Http\Requests\SubUnit;

use Illuminate\Foundation\Http\FormRequest;

class SubUnitRequest extends FormRequest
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
                $this->route()->sub_unit
                    ? "unique:sub_unit,code," . $this->route()->sub_unit
                    : "unique:sub_unit,code",
            ],
            "department_unit_id" => "exists:department_unit,id,deleted_at,NULL",
        ];
    }
}
