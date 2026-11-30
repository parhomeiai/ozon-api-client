<?php

namespace Escorp\OzonApiClient\Dto\V5\Postings;

use Escorp\OzonApiClient\Dto\OzonApiResponseDto;

/**
 * Валидация кодов маркировки
 */
class ExemplarValidateResponse extends OzonApiResponseDto
{
    /**
     *
     * @var array
     */
    public array $products = [];


    public static function fromArray(array $response): self
    {
        $ozonApiResponseDto = parent::fromArray($response);

        $dto = new self($ozonApiResponseDto->data);

        $products = $response['products'] ?? [];

        foreach ($products as $product) {
            $dto->products[] = ProductExemplarsDTO::fromArray($product);
        }

        return $dto;
    }

    /**
     * Возвращает товары
     * @return PostingDTO[]
     */
    public function products(): array
    {
        return $this->products;
    }
}
