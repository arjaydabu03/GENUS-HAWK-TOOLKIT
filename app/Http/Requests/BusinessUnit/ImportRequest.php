<?php

namespace App\Http\Requests\BusinessUnit;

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
                "unique:business_unit,code",
                "distinct",
            ],
            "*.name" => ["required"],
            "*.company_id" => [
                "required",
                "exists:companies,id,deleted_at,NULL",
            ],
        ];
    }
}
