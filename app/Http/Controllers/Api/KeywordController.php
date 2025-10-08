<?php

namespace App\Http\Controllers\Api;

use App\Models\Keyword;
use App\Response\Message;
use Illuminate\Http\Request;
use App\Function\ReturnFunction;
use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\Keyword\StoreRequest;

class KeywordController extends Controller
{
    public function index(DisplayRequest $request)
    {
        $status = $request->status;

        $keyword = Keyword::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($keyword->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        return ReturnFunction::response_function(Message::DISPLAY, $keyword);
    }

    public function store(StoreRequest $request)
    {
        $keyword = Keyword::create([
            "code" => $request->code,
            "name" => $request->name,
        ]);
        return ReturnFunction::save(Message::SAVE, $keyword);
    }

    public function update(StoreRequest $request, $id)
    {
        $keyword = Keyword::find($id);

        $not_found = Keyword::where("id", $id)->get();

        if ($not_found->isEmpty()) {
            return GlobalFunction::not_found(Status::NOT_FOUND);
        }
        $keyword->update([
            "code" => $request["code"],
            "name" => $request["name"],
        ]);

        return ReturnFunction::response_function(Message::UPDATE, $keyword);
    }

    public function destroy($id)
    {
        $keyword = Keyword::where("id", $id)
            ->withTrashed()
            ->get();

        if ($keyword->isEmpty()) {
            return ReturnFunction::not_found(Message::NOT_FOUND);
        }

        $keyword = Keyword::withTrashed()->find($id);
        $is_active = Keyword::withTrashed()
            ->where("id", $id)
            ->first();
        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $keyword->delete();
            $message = Message::ARCHIVE_STATUS;
        } else {
            $keyword->restore();
            $message = Message::RESTORE_STATUS;
        }
        return ReturnFunction::response_function($message, $keyword);
    }
}
