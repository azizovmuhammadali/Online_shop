<?php

namespace App\Services;

use App\Models\Incomes;
use Illuminate\Support\Facades\Http;

class IncomesService
{
    protected $host;
    protected $key;

    public function __construct()
    {
        $this->host = env('WB_API_HOST');
        $this->key = env('WB_API_KEY');
    }

    // API’dan ma’lumot olish
    public function getIncomes($dateFrom, $dateTo, $page = 1, $limit = 100)
    {
        $response = Http::get($this->host . '/api/incomes', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'page' => $page,
            'limit' => $limit,
            'key' => $this->key,
        ]);

        return $response->json();
    }
    public function saveIncomesToDb($incomesData)
    {
        if (!isset($incomesData['data'])) return;

        foreach ($incomesData['data'] as $item) {
            Incomes::updateOrCreate(
                ['income_id' => $item['income_id']],
                [
                    'date' => $item['date'],
                    'quantity' => $item['quantity'],
                ]
            );
        }
    }
}
