<?php

namespace App\Http\Controllers;

use App\Services\IncomesService;
use Illuminate\Http\Request;

class IncomesController extends Controller
{
    protected $incomesService;

    public function __construct(IncomesService $incomesService)
    {
        $this->incomesService = $incomesService;
    }

    public function index(Request $request)
    {
        $dateFrom = $request->query('dateFrom', now()->subDays(7)->format('Y-m-d'));
        $dateTo   = $request->query('dateTo', now()->format('Y-m-d'));
        $page     = $request->query('page', 1);
        $limit    = $request->query('limit', 100);

        $incomes = $this->incomesService->getIncomes($dateFrom, $dateTo, $page, $limit);
        $this->incomesService->saveIncomesToDb($incomes);

        return response()->json($incomes);
    }
}
