<?php

namespace Escorp\OzonApiClient\Api\Postings;

use Escorp\OzonApiClient\Api\AbstractOzonApi;
use Escorp\OzonApiClient\Dto\Postings\PostingsRequestDto;
use Escorp\OzonApiClient\Dto\Postings\PostingsListResponse;
use Escorp\OzonApiClient\Dto\Postings\PostingsRequestWithDto;


/**
 * Обработка заказов FBS и rFBS
 * https://docs.ozon.ru/api/seller/?__rr=1#tag/FBS
 */
class PostingsFbsApi extends AbstractOzonApi
{
    /**
     * Получить список необработанных отправлений
     * @param PostingsRequestDto $PostingsRequestDto
     * @return PostingsListResponse
     */
    public function unfulfilledList(PostingsRequestDto $PostingsRequestDto): PostingsListResponse
    {
        $url = $this->baseUrl . '/v4/posting/fbs/unfulfilled/list';

        $response = $this->request('POST', $url,[
            'json' => $PostingsRequestDto->toArray()
        ]);

        return PostingsListResponse::fromArray($response);
    }

    /**
     * Получить список всех необработанных отправлений
     * @param PostingsRequestDto $PostingsRequestDto
     * @return array | \Escorp\OzonApiClient\Dto\Postings\PostingDTO[]
     */
    public function unfulfilledListBatch(PostingsRequestDto $PostingsRequestDto): array
    {
        $result = [];

        do {
            $response = $this->unfulfilledList($PostingsRequestDto);

            $result = array_merge($result, $response->postings());

            $PostingsRequestDto->cursor = $response->cursor;

        } while ($response->has_next);

        return $result;
    }

    public function getPosting(string $postingNumber, ?PostingsRequestWithDto $postingsRequestWithDto)
    {
        $url = $this->baseUrl . '/v3/posting/fbs/get';

        $response = $this->request('POST', $url,[
            'json' => [
                
            ]
        ]);
    }



}
