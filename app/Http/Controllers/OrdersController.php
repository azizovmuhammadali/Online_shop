<?php

namespace App\Http\Controllers;

use App\Services\OrdersService;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    protected $ordersService;

    public function __construct(OrdersService $ordersService)
    {
        $this->ordersService = $ordersService;
    }

    public function index(Request $request)
    {
        $dateFrom = $request->query('dateFrom', now()->subDays(7)->format('Y-m-d'));
        $dateTo   = $request->query('dateTo', now()->format('Y-m-d'));
        $page     = $request->query('page', 1);
        $limit    = $request->query('limit', 100);
        
        $orders = $this->ordersService->getOrders($dateFrom, $dateTo, $page, $limit);
        
        $this->ordersService->saveOrdersToDb($orders);
        // faqat test uchun ekranga chiqarish
        return response()->json($orders);
        
    }
}
