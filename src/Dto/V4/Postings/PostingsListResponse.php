<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

use Escorp\OzonApiClient\Dto\OzonApiResponseDto;

/**
 * Список заказов
 */
class PostingsListResponse extends OzonApiResponseDto
{

    /**
     * Количество отправлений в ответе.
     * @var int
     */
    public int $count;

    /**
     * Указатель для выборки следующих данных.
     * @var string
     */
    public string $cursor;

    /**
     * true, если в ответе вернулись не все отправления.
     * @var bool
     */
    public bool $has_next;

    /**
     * Список товаров.
     * @var array | ItemDTO[]
     */
    public array $postings = [];

    public static function fromArray(array $response): self
    {
        $ozonApiResponseDto = parent::fromArray($response);

        $dto = new self($ozonApiResponseDto->data);

        $dto->count = $response['count'] ?? 0;

        $dto->cursor = $response['cursor'] ?? null;

        $dto->has_next = $response['has_next'] ?? false;

        $items = $response['postings'] ?? [];

        foreach ($items as $item) {
            $dto->postings[] = PostingDTO::fromArray($item);
        }

        return $dto;
    }

    /**
     * Возвращает заказы
     * @return PostingDTO[]
     */
    public function postings(): array
    {
        return $this->postings;
    }
}
