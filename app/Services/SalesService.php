<?php
namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Facades\Http;

class SalesService
{
    protected $host;
    protected $key;

    public function __construct()
    {
        $this->host = env('WB_API_HOST');
        $this->key = env('WB_API_KEY');
    }

    public function getSales($dateFrom, $dateTo, $page = 1, $limit = 100)
    {
        $response = Http::get($this->host . '/api/sales', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'page' => $page,
            'limit' => $limit,
            'key' => $this->key,
        ]);

        return $response->json();
    }
   public function saveSalesToDb($salesData)
{
    if (!isset($salesData['data'])) return;

    foreach ($salesData['data'] as $item) {
        Sale::updateOrCreate(
            ['sale_id' => $item['sale_id']],
            [
                'date' => $item['date'],
                'amount' => $item['total_price'], 
                'total_price' => $item['total_price'],
                'for_pay' => $item['for_pay'],
                'finished_price' => $item['finished_price'],
                'price_with_disc' => $item['price_with_disc'],
            ]
        );
    }
}

}
