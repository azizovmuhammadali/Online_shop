<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class OrdersService
{
    protected $host;
    protected $key;

    public function __construct()
    {
        $this->host = env('WB_API_HOST');
        $this->key = env('WB_API_KEY');
    }

    public function getOrders($dateFrom, $dateTo, $page = 1, $limit = 100)
    {
        $response = Http::get($this->host . '/api/orders', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'page' => $page,
            'limit' => $limit,
            'key' => $this->key,
        ]);

        return $response->json();
    }
   public function saveOrdersToDb($ordersData)
{
    if (!isset($ordersData['data'])) return;

    foreach ($ordersData['data'] as $item) {
        Order::updateOrCreate(
            ['order_id' => $item['g_number']],
            [
                'date' => $item['date'],
                'amount' => $item['total_price'], 
                'total_price' => $item['total_price'],
            ]
        );
    }
}
}
