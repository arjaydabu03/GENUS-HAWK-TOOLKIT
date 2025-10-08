<?php

namespace App\Http\Requests\Transaction;

use Carbon\Carbon;
use App\Models\Cutoff;
use App\Response\Message;
use App\Models\ApproverSetup;
use Illuminate\Validation\Rule;
use App\Function\ReturnFunction;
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
            "date_needed" => "required",
            "company.id" => "required",
            "company.code" => "required",
            "company.name" => "required",

            "business_unit.id" => "required",
            "business_unit.code" => "required",
            "business_unit.name" => "required",

            "department.id" => "required",
            "department.code" => "required",
            "department.name" => "required",

            "department_unit.id" => "required",
            "department_unit.code" => "required",
            "department_unit.name" => "required",

            "sub_unit.id" => "required",
            "sub_unit.code" => "required",
            "sub_unit.name" => "required",

            "location.id" => "required",
            "location.code" => "required",
            "location.name" => "required",

            "keyword.id" => "required",
            "keyword.code" => "required",
            "keyword.name" => "required",

            "order.*.material.id" => ["required", "distinct"],
            "order.*.material.code" => [
                "required",
                "exists:material,code,deleted_at,NULL",
                "duplicate_item",
            ],
        ];
    }
    public function attributes()
    {
        return [
            "order.*.material.code" => "material",
            "order.*.material.id" => "Item",
        ];
    }

    public function messages()
    {
        return [
            "unique" => "This :attribute has already been ordered.",
            "distinct" => "This :attribute has already been ordered.",
            "required" => "This :attribute is required.",
            "order.*.material.code.duplicate_item" =>
                "This :attribute has already been ordered.",
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // $validator->errors()->add("custom", $this->user()->id);
            // $validator->errors()->add("custom", $this->route()->id);
            // $validator->errors()->add("custom", "STOP!");
            $time_now = Carbon::now()
                ->timezone("Asia/Manila")
                ->format("H:i");
            $date_today = Carbon::now()
                ->timeZone("Asia/Manila")
                ->format("Y-m-d");
            $cutoff_time = Cutoff::get()->value("time");

            $cutoff = date("H:i", strtotime($cutoff_time));

            $is_rush =
                date("Y-m-d", strtotime($this->input("date_needed"))) ==
                    $date_today && $time_now > $cutoff;

            $with_rush_remarks = !empty($this->input("rush"));

            if ($date_today > $this->input("date_needed")) {
                $validator->errors()->add("date_needed", "Invalid date");
            }

            if ($cutoff_time !== null) {
                if ($is_rush && !$with_rush_remarks) {
                    $validator->errors()->add("rush", "cut off reach.");
                }
            }

            // $approver_setup = ApproverSetup::where(
            //     "charging_id",
            //     $this->input("charging.id")
            // )

            //     ->get()
            //     ->first();

            // if (!$approver_setup) {
            //     return $validator
            //         ->errors()
            //         ->add("approver_name", Message::APPROVER_NOT_FOUND);
            // }
        });
    }
}
