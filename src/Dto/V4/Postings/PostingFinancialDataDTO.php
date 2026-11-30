<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

use InvalidArgumentException;

/**
 * Информация о стоимости товара, размере скидки, выплате и комиссии.
 */
class PostingFinancialDataDTO
{
    /**
     * Код региона, откуда отправляется заказ
     * @var string|null
     */
    public ?string $cluster_from;

    /**
     * Код региона, куда доставляется заказ.
     * @var string|null
     */
    public ?string $cluster_to;

    /**
     * Информация о стоимости товара, размере скидки, выплате и комиссии.
     * @var array | PostingFinancialDataProductDTO[]
     */
    public array $products = [];

    function __construct(?string $cluster_from, ?string $cluster_to, array $products)
    {
        foreach ($products as $p) {
            if (!$p instanceof PostingFinancialDataProductDTO) {
                throw new InvalidArgumentException('products must contain PostingFinancialDataProductDTO');
            }
        }

        $this->cluster_from = $cluster_from;
        $this->cluster_to = $cluster_to;
        $this->products = $products;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $products = [];
        foreach ($data['products'] ?? [] as $product) {
            $products[] = PostingFinancialDataProductDTO::fromArray($product);
        }

        return new self(
            $data['cluster_from'] ?? null,
            $data['cluster_to'] ?? null,
            $products
        );
    }

}
