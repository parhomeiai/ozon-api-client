<?php

namespace Escorp\OzonApiClient\Api\Postings;

use Escorp\OzonApiClient\Api\AbstractOzonApi;
use Escorp\OzonApiClient\Dto\V5\Postings\ExemplarValidateResponse;
use Escorp\OzonApiClient\Dto\V5\Postings\ProductExemplarsDTO;

use InvalidArgumentException;

/**
 * Управление кодами маркировки и сборкой заказов для FBS/rFBS
 * https://docs.ozon.ru/api/seller/?__rr=1#tag/FBSandrFBSMarks
 */
class PostingProductFbsApi extends AbstractOzonApi
{

    public function exemplarValidate(string $postingNumber, array $products): ExemplarValidateResponse
    {
        foreach ($products as $p) {
            if (!$p instanceof ProductExemplarsDTO) {
                throw new InvalidArgumentException('products must contain ProductExemplarsDTO');
            }
        }

        $p = [];

        /**
         * @param ProductExemplarsDTO $product
         */
        foreach($products as $product){
            $p[] = $product->toArray();
        }

        $url = $this->baseUrl . '/v5/fbs/posting/product/exemplar/validate';

        $response = $this->request('POST', $url,[
            'json' => [
                'posting_number' => $postingNumber,
                'products' => $p
            ]
        ]);

        return ExemplarValidateResponse::fromArray($response);
    }


}
