<?php

namespace Escorp\OzonApiClient\Dto\V5\Postings;

use InvalidArgumentException;

/**
 * Товар с маркировкой
 */
class ProductExemplarsDTO
{
    /**
     * Идентификатор товара в системе Ozon — SKU
     * @var int
     */
    public int $product_id;

    /**
     * Информация об экземплярах
     * @var array | ExemplarDTO[]
     */
    public array $exemplars;

    /**
     * Код ошибки
     * @var string|null
     */
    public ?string $error;

    /**
     *
     * @var bool|null
     */
    public ?bool $valid;

    /**
     *
     * @param int $product_id
     * @param array | ExemplarDTO[] $exemplars
     */
    function __construct(int $product_id, array $exemplars, ?string $error = null, ?bool $valid = null)
    {
        foreach ($exemplars as $e) {
            if (!$e instanceof ExemplarDTO) {
                throw new InvalidArgumentException('exemplars must contain ExemplarDTO');
            }
        }

        $this->product_id = $product_id;
        $this->exemplars = $exemplars;
        $this->error = $error;
        $this->valid = $valid;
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
            (int)($data['product_id'] ?? null),
            $exemplars,
            $data['error'] ?? null,
            $data['valid'] ?? null
        );
    }

    public function toArray(): array
    {
        $exemplars = [];

        /**
         * @param ExemplarDTO $exemplar
         */
        foreach($this->exemplars as $exemplar){
            $exemplars[] = $exemplar->toArray();
        }

        return array_filter([
            'product_id' => $this->product_id,
            'exemplars' => $exemplars
        ], fn($v) => $v !== null);
    }

}
