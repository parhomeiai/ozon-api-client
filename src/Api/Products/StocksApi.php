<?php

namespace Escorp\OzonApiClient\Api\Products;

use Escorp\OzonApiClient\Dto\Products\StockDTO;

use InvalidArgumentException;


/**
 * Остатки
 * https://docs.ozon.ru/api/seller/?__rr=1&abt_att=1#tag/PricesandStocksAPI
 */
class StocksApi extends AbstractOzonApi
{

    /**
     * Обновить количество товаров на складах
     * https://docs.ozon.ru/api/seller/?__rr=1&abt_att=1#operation/ProductAPI_ProductsStocksV2
     *
     * @param array $stocks
     * @return type
     * @throws InvalidArgumentException
     */
    public function updateStocks(array $stocks)
    {
        if(count($stocks) > 100){
            throw new InvalidArgumentException('stocks must be an array of no more than 100 elements');
        }

        foreach ($stocks as $s) {
            if (!$s instanceof StockDto) {
                throw new InvalidArgumentException('stocks must contain StockDto');
            }
        }

        $response = $this->request(
            'POST',
            $this->baseUrl. '/v2/products/stocks',
            [
                'json' => [
                    'stocks' => array_map(function(StockDto $stock){return $stock->toArray();}, $stocks),
                ],
            ]
        );

        return $response;
    }


    public function updateStocksBatch(array $stocks, int $chunk = 100): StocksBatchResponse
    {
        $stocksBatchResponse = new StocksBatchResponse();

        foreach (array_chunk($stocks, $chunk) as $index => $part) {
            try{
                $stocksBatchResponse->stocks[$index] = $part;
                $this->updateStocks($part);
            }catch(WbApiClientException $e){
                $stocksBatchResponse->errors[$index] = new ResponseErrorDto(
                    $part,
                    $e->getMessage(),
                    $e
                );
            }

            usleep(800_000);
        }

        return $stocksBatchResponse;
    }
}
