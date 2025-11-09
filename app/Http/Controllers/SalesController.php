<?php

namespace App\Http\Controllers;

use App\Services\SalesService;
use Illuminate\Http\Request;
use App\Services\WbApiService;

class SalesController extends Controller
{
    protected $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function index(Request $request)
    {
        $dateFrom = $request->query('dateFrom', now()->subDays(7)->format('Y-m-d'));
        $dateTo   = $request->query('dateTo', now()->format('Y-m-d'));
        $page     = $request->query('page', 1);
        $limit    = $request->query('limit', 100);

        $sales = $this->salesService->getSales($dateFrom, $dateTo, $page, $limit);
        $this->salesService->saveSalesToDb($sales);
        // faqat test uchun ekranga chiqarish
        return response()->json($sales);
    }
}
