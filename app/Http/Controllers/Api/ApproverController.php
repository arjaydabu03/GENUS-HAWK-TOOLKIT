<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Approver;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Models\ApproverSetup;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApproversRequest;
use App\Http\Resources\TransactionResource;

class ApproverController extends Controller
{
    public function index(ApproversRequest $request)
    {
        $status = $request->status;
        $my_id = Auth()->user()->id;

        $charging = ApproverSetup::with("approver")
            ->get()
            ->pluck("approver")
            ->toArray();

        $charge = array_merge(...$charging);

        $filtered = collect($charge)
            ->where("approver_id", $my_id)
            ->pluck("charging_id");

        $transaction = Approver::with("orders")
            ->whereIn("charging_id", $filtered)
            ->useFilters()
            ->dynamicPaginate();

        if ($transaction->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        TransactionResource::collection($transaction);

        return ReturnFunction::response_function(
            Message::DISPLAY,
            $transaction
        );
    }

    public function approved_transaction(Request $request, $id)
    {
        //search transaction by id to approved specific transaction
        $current_login = Auth()->user();

        $transaction = Approver::with("orders")->find($id);

        $transaction->update([
            "approver_id" => $current_login->id,
            "approver_name" => $current_login->account_name,
            "date_approved" => Carbon::now()
                ->timezone("asia/Manila")
                ->format("y-m-d H:i"),
            "status" => "APPROVED",
        ]);

        $collect_result = new TransactionResource($transaction);

        return ReturnFunction::response_function(
            Message::TRANSACTION_APPROVE,
            $collect_result
        );
    }

    public function return_transaction(Request $request, $id)
    {
        //search transaction by id to return specific transaction

        $date_today = Carbon::now()
            ->timezone("asia/Manila")
            ->format("y-m-d H:i");

        $transaction = Approver::with("orders")->find($id);

        $transaction->update([
            "approver_id" => null,
            "approver_name" => null,
            "date_approved" => null,
            "status" => "RETURN",
            "reason" => $request->reason,
        ]);

        $collect_result = new TransactionResource($transaction);

        return ReturnFunction::response_function(
            Message::TRANSACTION_RETURN,
            $collect_result
        );
    }

    public function cancel_transaction(Request $request, $id)
    {
        //search transaction by id to cancel specific transaction

        $current_login = Auth()->user();

        $transaction = Approver::with("orders")->find($id);

        if ($transaction->whereNotNull("date_served")) {
            return ReturnFunction::invalid(Message::INVALID_CANCEL);
        }

        $transaction->update([
            "approver_id" => null,
            "approver_name" => null,
            "date_approved" => null,
            "status" => "CANCELLED",
            "reason" => $request->reason,
            "deleted_at" => Carbon::now()
                ->timezone("asia/Manila")
                ->format("y-m-d H:i"),
        ]);

        Transaction::withTrashed()
            ->where("id", $id)
            ->delete();
        Order::where("transaction_id", $id)->delete();

        $collect_result = new TransactionResource($transaction);

        return ReturnFunction::response_function(
            Message::TRANSACTION_CANCEL,
            $collect_result
        );
    }

    public function reject_transaction(Request $request, $id)
    {
        //search transaction by id to reject specific transaction

        $date_today = Carbon::now()
            ->timezone("asia/Manila")
            ->format("y-m-d H:i");

        $current_login = Auth()->user();

        $transaction = Approver::with("orders")->find($id);

        $transaction->update([
            "approver_id" => null,
            "approver_name" => null,
            "date_approved" => null,
            "status" => "REJECT",
            "reason" => $request->reason,
        ]);

        $collect_result = new TransactionResource($transaction);

        return ReturnFunction::response_function(
            Message::TRANSACTION_REJECT,
            $collect_result
        );
    }
}
