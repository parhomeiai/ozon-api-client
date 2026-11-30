<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Размеры товара
 */
class ProductDimensionsDTO
{

    /**
     * Высота упаковки.
     * @var string|null
     */
    public ?string $height;

    /**
     * Длина товара
     * @var string|null
     */
    public ?string $length;

    /**
     * Вес товара в упаковке
     * @var string|null
     */
    public ?string $weight;

    /**
     * Ширина упаковки
     * @var string|null
     */
    public ?string $width;

    /**
     *
     * @param string|null $height
     * @param string|null $length
     * @param string|null $weight
     * @param string|null $width
     */
    function __construct(?string $height, ?string $length, ?string $weight, ?string $width) {
        $this->height = $height;
        $this->length = $length;
        $this->weight = $weight;
        $this->width = $width;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['height'] ?? null,
            $data['length'] ?? null,
            $data['weight'] ?? null,
            $data['width'] ?? null
        );
    }

}
