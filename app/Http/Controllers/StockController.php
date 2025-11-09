<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StocksService;

class StockController extends Controller
{
      protected $stocksService;

    public function __construct(StocksService $stocksService)
    {
        $this->stocksService = $stocksService;
    }

    public function index(Request $request)
    {
       $dateFrom = $request->query('dateFrom', now()->format('Y-m-d'));
        $stocks = $this->stocksService->getStocks($dateFrom);
        $this->stocksService->saveStocksToDb($stocks);

        return response()->json($stocks);
    }
}
