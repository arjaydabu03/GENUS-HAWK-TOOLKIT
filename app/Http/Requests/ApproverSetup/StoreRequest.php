<?php

namespace App\Http\Requests\ApproverSetup;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            "charging.id" => ["required"],
            "charging.code" => [
                "required",
                $this->route()->approver_setup
                    ? "unique:approver_setup,charging_code," .
                        $this->route()->approver_setup
                    : "unique:approver_setup,charging_code",
            ],
            "charging.name" => ["required"],

            "company.id" => ["required"],
            "company.code" => ["required"],
            "company.name" => ["required"],

            "business_unit.id" => ["required"],
            "business_unit.code" => ["required"],
            "business_unit.name" => ["required"],

            "department.id" => ["required"],
            "department.code" => ["required"],
            "department.name" => ["required"],

            "department_unit.id" => ["required"],
            "department_unit.code" => ["required"],
            "department_unit.name" => ["required"],

            "sub_unit.id" => ["required"],
            "sub_unit.code" => ["required"],
            "sub_unit.name" => ["required"],

            "location.id" => ["required"],
            "location.code" => ["required"],
            "location.name" => ["required"],
        ];
    }
}
