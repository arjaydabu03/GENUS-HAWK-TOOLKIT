<?php

namespace App\Http\Requests\ApproverSetup;

use Illuminate\Validation\Rule;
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
        $charging_code = $this->input("*.charging.code");
        return [
            "*.approver_id" => "required",
            Rule::unique("approver_setup", "approver_id")->where(
                "charging_code",
                $charging_code
            ),
        ];
    }
}
