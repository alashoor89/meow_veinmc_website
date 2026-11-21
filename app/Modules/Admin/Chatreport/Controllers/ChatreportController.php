<?php

namespace App\Modules\Admin\Chatreport\Controllers;

use App\Modules\Admin\Chatreport\Models\ChatReport;
use App\Modules\Admin\Chatreport\Requests\ChatReportRequest;
use App\VeinConnector;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use JsonException;
use Saloon\Exceptions\Request\FatalRequestException;
use Saloon\Exceptions\Request\RequestException;

class ChatreportController extends Controller
{
    /**
     * @throws FatalRequestException
     * @throws RequestException
     * @throws JsonException
     */
    public function index(string $id): View|Factory|\Illuminate\View\View|RedirectResponse
    {

        $connector = new VeinConnector;
        $report = new ChatReportRequest($id);
        $request = $connector->send($report);

        if($request->successful()) {
            return view("pages.admin.chatreport.id", ["report" => new ChatReport($id, $request->json()['data'])]);
        }

        return redirect()->route("home");
    }
}
