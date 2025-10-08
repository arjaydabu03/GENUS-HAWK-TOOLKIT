<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Report;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ViewRequest;
use App\Http\Resources\TransactionResource;

class ReportController extends Controller
{
    public function index(ViewRequest $request)
    {
        $status = $request->status;
        $report = Report::with("orders")
            ->useFilters()
            ->dynamicPaginate();

        if ($report->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        TransactionResource::collection($report);

        return ReturnFunction::response_function(Message::DISPLAY, $report);
    }

    public function serve(Request $request, $id)
    {
        $serve = Report::where("id", $id);

        $not_found = $serve->get()->first();
        if (!$not_found) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $serve->update([
            "status" => "SERVED",
            "date_served" => Carbon::now()
                ->timeZone("Asia/Manila")
                ->format("Y-m-d"),
        ]);

        $serve = new TransactionResource($serve->get()->first());

        return ReturnFunction::response_function(
            Message::TRANSACTION_SERVE,
            $serve
        );
    }

    public function update(Request $request, $id)
    {
        $transaction = Report::find($id);

        $my_id = Auth()->user()->account_name;

        if (!$transaction) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $invalid_approved = $transaction
            ->where("id", $id)
            ->whereNotNull("date_approved")
            ->get();

        if ($invalid_approved->isEmpty()) {
            return ReturnFunction::invalid(Message::INVALID_UPDATE_REPORT);
        }

        $orders = $request->order;

        $transaction->update([
            "customer_charging_id" => $request["customer"]["id"],
            "customer_charging_code" => $request["customer"]["code"],
            "customer_charging_name" => $request["customer"]["name"],
            "charging_id" => $request["charging"]["id"],
            "charging_code" => $request["charging"]["code"],
            "charging_name" => $request["charging"]["name"],
            "charge_company_id" => $request["company"]["id"],
            "charge_company_code" => $request["company"]["code"],
            "charge_company_name" => $request["company"]["name"],
            "charge_business_unit_id" => $request["business_unit"]["id"],
            "charge_business_unit_code" => $request["business_unit"]["code"],
            "charge_business_unit_name" => $request["business_unit"]["name"],
            "charge_department_id" => $request["department"]["id"],
            "charge_department_code" => $request["department"]["code"],
            "charge_department_name" => $request["department"]["name"],
            "charge_department_unit_id" => $request["department_unit"]["id"],
            "charge_department_unit_code" =>
                $request["department_unit"]["code"],
            "charge_department_unit_name" =>
                $request["department_unit"]["name"],
            "charge_sub_unit_id" => $request["sub_unit"]["id"],
            "charge_sub_unit_code" => $request["sub_unit"]["code"],
            "charge_sub_unit_name" => $request["sub_unit"]["name"],
            "charge_location_id" => $request["location"]["id"],
            "charge_location_code" => $request["location"]["code"],
            "charge_location_name" => $request["location"]["name"],
            "updated_by" => $my_id,
            "status" => $request->status,
        ]);

        $newOrders = collect($orders)
            ->pluck("id")
            ->toArray();
        $currentOrders = Order::where("transaction_id", $id)
            ->get()
            ->pluck("id")
            ->toArray();

        foreach ($currentOrders as $order_id) {
            if (!in_array($order_id, $newOrders)) {
                Order::where("id", $order_id)->forceDelete();
            }
        }

        foreach ($orders as $index => $value) {
            Order::withTrashed()->updateOrCreate(
                [
                    "id" => $value["id"] ?? null,
                ],
                [
                    "transaction_id" => $transaction->id,
                    "requestor_id" => $transaction->requestor_id,
                    "material_id" => $value["material"]["id"],
                    "material_code" => $value["material"]["code"],
                    "material_name" => $value["material"]["name"],
                    "uom_id" => $value["uom"]["id"],
                    "uom_code" => $value["uom"]["code"],
                    "uom_description" => $value["uom"]["description"],
                    "category_id" => $value["category"]["id"],
                    "category_name" => $value["category"]["name"],
                    "quantity" => $value["quantity"],
                    "remarks" => $value["remarks"],
                ]
            );
        }

        new TransactionResource($transaction);

        return ReturnFunction::response_function(Message::UPDATE, $transaction);
    }
}
