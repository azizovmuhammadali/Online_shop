<?php

namespace App\Services;

use App\Models\Stock;
use Illuminate\Support\Facades\Http;

class StocksService
{
  protected $host;
    protected $key;

    public function __construct()
    {
        $this->host = env('WB_API_HOST');
        $this->key = env('WB_API_KEY');
    }
     public function getStocks($dateFrom)
    { 
        $response = Http::get($this->host . '/api/stocks', [
        'dateFrom' => $dateFrom,
        'key' => $this->key,
    ]);

    return $response->json();
    }
    
    public function saveStocksToDb($stocksData)
    {
        if (!isset($stocksData['data'])) return;

        foreach ($stocksData['data'] as $item) {
            Stock::updateOrCreate(
                ['nm_id' => $item['nm_id']], 
                [
                    'warehouse_name' => $item['warehouse_name'],
                    'quantity' => $item['quantity'] ?? 0,
                ]
            );
        }
    }
}
