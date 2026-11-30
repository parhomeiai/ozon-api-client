<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

use InvalidArgumentException;

/**
 * Информация по продуктам
 */
class PostingProductExemplarsDTO
{

    /**
     * Список IMEI мобильных устройств
     * @var array
     */
    public array $exemplars;

    /**
     * Идентификатор товара в системе Ozon — SKU
     * @var int|null
     */
    public ?int $sku;

    /**
     *
     * @param array $exemplars
     * @param int|null $sku
     * @throws InvalidArgumentException
     */
    function __construct(array $exemplars, ?int $sku)
    {

        foreach ($exemplars as $e) {
            if (!$e instanceof ExemplarDTO) {
                throw new InvalidArgumentException('exemplars must contain ExemplarDTO');
            }
        }

        $this->exemplars = $exemplars;
        $this->sku = $sku;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $exemplars = [];
        foreach ($data['exemplars'] ?? [] as $exemplar) {
            $exemplars[] = ExemplarDTO::fromArray($exemplar);
        }
        
        return new self(
            $exemplars,
            $data['sku'] ?? null
        );
    }
}
