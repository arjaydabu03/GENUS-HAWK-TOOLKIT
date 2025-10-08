<?php

namespace App\Http\Requests\SubUnit;

use Illuminate\Foundation\Http\FormRequest;

class ImportRequest extends FormRequest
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
            "*.code" => [
                "required",
                "string",
                "unique:sub_unit,code",
                "distinct",
            ],
            "*.name" => ["required"],
            "*.department_unit_id" => [
                "required",
                "exists:department_unit,id,deleted_at,NULL",
            ],
        ];
    }
}
