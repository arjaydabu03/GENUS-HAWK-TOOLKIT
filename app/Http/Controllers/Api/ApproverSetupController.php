<?php

namespace App\Http\Controllers\Api;

use App\Response\Message;
use App\Models\ApproverTag;
use Illuminate\Http\Request;
use App\Models\ApproverSetup;
use App\Function\ReturnFunction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\ApproverSetup\StoreRequest;
use App\Http\Requests\ApproverSetup\ImportRequest;

class ApproverSetupController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $approver_setup = ApproverSetup::with("approver")
            ->when($status === "inactive", function ($query) {
                $query->onlyTrashed();
            })
            ->useFilters()
            ->dynamicPaginate();

        if ($approver_setup->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(
            Message::DISPLAY,
            $approver_setup
        );
    }
    public function store(StoreRequest $request)
    {
        $approver_setup = new ApproverSetup([
            "charging_id" => $request->charging["id"],
            "charging_code" => $request->charging["code"],
            "charging_name" => $request->charging["name"],

            "company_id" => $request->company["id"],
            "company_code" => $request->company["code"],
            "company_name" => $request->company["name"],

            "business_unit_id" => $request->business_unit["id"],
            "business_unit_code" => $request->business_unit["code"],
            "business_unit_name" => $request->business_unit["name"],

            "department_id" => $request->department["id"],
            "department_code" => $request->department["code"],
            "department_name" => $request->department["name"],

            "department_unit_id" => $request->department_unit["id"],
            "department_unit_code" => $request->department_unit["code"],
            "department_unit_name" => $request->department_unit["name"],

            "sub_unit_id" => $request->sub_unit["id"],
            "sub_unit_code" => $request->sub_unit["code"],
            "sub_unit_name" => $request->sub_unit["name"],

            "location_id" => $request->location["id"],
            "location_code" => $request->location["code"],
            "location_name" => $request->location["name"],
        ]);

        $approver_setup->save();

        $approver = $request["approver"];

        foreach ($approver as $key => $value) {
            ApproverTag::create([
                "set_up_id" => $approver_setup->id,
                "approver_id" => $approver[$key]["approver_id"],
                "approver_name" => $approver[$key]["approver_name"],
                "charging_id" => $approver_setup->charging_id,
                "charging_code" => $approver_setup->charging_code,
                "charging_name" => $approver_setup->charging_name,
            ]);
        }

        return ReturnFunction::save(Message::SAVE, $approver_setup);
    }

    public function update(StoreRequest $request, $id)
    {
        $approver_setup = ApproverSetup::find($id);

        $not_found = ApproverSetup::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $approver = $request["approver"];

        $newTagged = collect($approver)
            ->pluck("approver_id")
            ->toArray();

        $currentTagged = ApproverTag::where("set_up_id", $id)
            ->get()
            ->pluck("id")
            ->toArray();

        foreach ($currentTagged as $charging_id) {
            if (!in_array($charging_id, $newTagged)) {
                ApproverTag::where("set_up_id", $id)->forceDelete();
            }
        }

        foreach ($approver as $key => $value) {
            if (!in_array($value["approver_id"], $currentTagged)) {
                ApproverTag::create([
                    "set_up_id" => $approver_setup->id,
                    "approver_id" => $value["approver_id"],
                    "approver_name" => $value["approver_name"],
                    "charging_id" => $approver_setup->charging_id,
                    "charging_code" => $approver_setup->charging_code,
                    "charging_name" => $approver_setup->charging_name,
                ]);
            }
        }
        $approver_setup->update([
            "charging_id" => $request->charging["id"],
            "charging_code" => $request->charging["code"],
            "charging_name" => $request->charging["name"],

            "company_id" => $request["company"]["id"],
            "company_code" => $request["company"]["code"],
            "company_name" => $request["company"]["name"],

            "business_unit_id" => $request["business_unit"]["id"],
            "business_unit_code" => $request["business_unit"]["code"],
            "business_unit_name" => $request["business_unit"]["name"],

            "department_id" => $request["department"]["id"],
            "department_code" => $request["department"]["code"],
            "department_name" => $request["department"]["name"],

            "department_unit_id" => $request["department_unit"]["id"],
            "department_unit_code" => $request["department_unit"]["code"],
            "department_unit_name" => $request["department_unit"]["name"],

            "sub_unit_id" => $request["sub_unit"]["id"],
            "sub_unit_code" => $request["sub_unit"]["code"],
            "sub_unit_name" => $request["sub_unit"]["name"],

            "location_id" => $request["location"]["id"],
            "location_code" => $request["location"]["code"],
            "location_name" => $request["location"]["name"],
        ]);

        return ReturnFunction::response_function(
            Message::UPDATE,
            $approver_setup
        );
    }

    public function destroy($id)
    {
        $approver_setup = ApproverSetup::where("id", $id)
            ->withTrashed()
            ->get();

        if ($approver_setup->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $approver_setup = ApproverSetup::withTrashed()->find($id);
        $is_active = ApproverSetup::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $approver_setup->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $approver_setup->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $approver_setup);
    }
    public function import(ImportRequest $request)
    {
        $import = $request->all();

        foreach ($import as $approver_setup) {
            $approver_setup = ApproverSetup::create([
                "approver_id" => $approver_setup["approver_id"],
                "approver_name" => $approver_setup["approver_name"],

                "charging_id" => $approver_setup["charging"]["id"],
                "charging_code" => $approver_setup["charging"]["code"],
                "charging_name" => $approver_setup["charging"]["name"],

                "company_id" => $approver_setup["company"]["id"],
                "company_code" => $approver_setup["company"]["code"],
                "company_name" => $approver_setup["company"]["name"],

                "business_unit_id" => $approver_setup["business_unit"]["id"],
                "business_unit_code" =>
                    $approver_setup["business_unit"]["code"],
                "business_unit_name" =>
                    $approver_setup["business_unit"]["name"],

                "department_id" => $approver_setup["department"]["id"],
                "department_code" => $approver_setup["department"]["code"],
                "department_name" => $approver_setup["department"]["name"],

                "department_unit_id" =>
                    $approver_setup["department_unit"]["id"],
                "department_unit_code" =>
                    $approver_setup["department_unit"]["code"],
                "department_unit_name" =>
                    $approver_setup["department_unit"]["name"],

                "sub_unit_id" => $approver_setup["sub_unit"]["id"],
                "sub_unit_code" => $approver_setup["sub_unit"]["code"],
                "sub_unit_name" => $approver_setup["sub_unit"]["name"],

                "location_id" => $approver_setup["location"]["id"],
                "location_code" => $approver_setup["location"]["code"],
                "location_name" => $approver_setup["location"]["name"],
            ]);
        }

        return ReturnFunction::save(Message::IMPORT, $import);
    }
}
