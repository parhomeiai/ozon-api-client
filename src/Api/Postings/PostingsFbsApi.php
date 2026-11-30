<?php

namespace Escorp\OzonApiClient\Api\Postings;

use Escorp\OzonApiClient\Api\AbstractOzonApi;
use Escorp\OzonApiClient\Dto\V4\Postings\PostingsRequestDto as PostingsRequestDtoV4;
use Escorp\OzonApiClient\Dto\V4\Postings\PostingsListResponse as PostingsListResponseV4;
use Escorp\OzonApiClient\Dto\V3\Postings\PostingsRequestWithDto as PostingsRequestWithDtoV3;
use Escorp\OzonApiClient\Dto\V3\Postings\PostingDTO;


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
    public function unfulfilledListV4(PostingsRequestDtoV4 $PostingsRequestDto): PostingsListResponseV4
    {
        $url = $this->baseUrl . '/v4/posting/fbs/unfulfilled/list';

        $response = $this->request('POST', $url,[
            'json' => $PostingsRequestDto->toArray()
        ]);

        return PostingsListResponseV4::fromArray($response);
    }

    /**
     * Получить список всех необработанных отправлений
     * @param PostingsRequestDto $PostingsRequestDto
     * @return array | \Escorp\OzonApiClient\Dto\Postings\PostingDTO[]
     */
    public function unfulfilledListBatchV4(PostingsRequestDtoV4 $PostingsRequestDto): array
    {
        $result = [];

        do {
            $response = $this->unfulfilledListV4($PostingsRequestDto);

            $result = array_merge($result, $response->postings());

            $PostingsRequestDto->cursor = $response->cursor;

        } while ($response->has_next);

        return $result;
    }

    /**
     * Получить список отправлений
     * @param \Escorp\OzonApiClient\Dto\V4\Postings\PostingsRequestDto $PostingsRequestDto
     * @return \Escorp\OzonApiClient\Dto\V4\Postings\PostingsListResponse
     */
//    public function listV4(\Escorp\OzonApiClient\Dto\V4\Postings\PostingsRequestDto $PostingsRequestDto): \Escorp\OzonApiClient\Dto\V4\Postings\PostingsListResponse
//    {
//        $url = $this->baseUrl . '/v4/posting/fbs/list';
//
//        $response = $this->request('POST', $url,[
//            'json' => $PostingsRequestDto->toArray()
//        ]);
//
//        return PostingsListResponseV4::fromArray($response);
//    }

    /**
     * Получить информацию об отправлении по идентификатору
     * @param string $postingNumber
     * @param PostingsRequestWithDtoV3|null $postingsRequestWithDto
     * @return PostingDTO
     */
    public function getPostingV3(string $postingNumber, ?PostingsRequestWithDtoV3 $postingsRequestWithDto = null): PostingDTO
    {
        $url = $this->baseUrl . '/v3/posting/fbs/get';

        $json = [
            'posting_number' => $postingNumber
        ];

        if($postingsRequestWithDto){
            $json['with'] = $postingsRequestWithDto->toArray();
        }

        $response = $this->request('POST', $url,[
            'json' => $json
        ]);

        return PostingDTO::fromArray($response['result'] ?? $response);
    }



}
