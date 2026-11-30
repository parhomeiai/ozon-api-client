<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Товар в отправлении.
 */
class PostingProductDTO
{

    /**
     * Список IMEI мобильных устройств
     * @var array
     */
    public array $imei;

    /**
     * true, если товар отслеживаемый.
     * @var bool|null
     */
    public ?bool $is_blr_traceable;

    /**
     * true, если Ozon выкупил товар.
     * @var bool|null
     */
    public ?bool $is_marketplace_buyout;

    /**
     * Название товара.
     * @var string|null
     */
    public ?string $name;

    /**
     * Идентификатор товара в системе продавца — артикул
     * @var string|null
     */
    public ?string $offer_id;

    /**
     * Цена товара.
     * @var PriceDTO|null
     */
    public ?PriceDTO $price;

    /**
     * Цвет товара.
     * @var string|null
     */
    public ?string $product_color;

    /**
     * Количество товара в отправлении.
     * @var int|null
     */
    public ?int $quantity;

    /**
     * true, если товар можно опломбировать.
     * @var bool|null
     */
    public ?bool $sealing_allowed;

    /**
     * Идентификатор товара в системе Ozon — SKU
     * @var int|null
     */
    public ?int $sku;

    /**
     * Вес товара в упаковке.
     * @var float|null
     */
    public ?float $weight;

    function __construct(array $imei, ?bool $is_blr_traceable, ?bool $is_marketplace_buyout, ?string $name, ?string $offer_id, ?PriceDTO $price, ?string $product_color, ?int $quantity, ?bool $sealing_allowed, ?int $sku, ?float $weight) {
        $this->imei = $imei;
        $this->is_blr_traceable = $is_blr_traceable;
        $this->is_marketplace_buyout = $is_marketplace_buyout;
        $this->name = $name;
        $this->offer_id = $offer_id;
        $this->price = $price;
        $this->product_color = $product_color;
        $this->quantity = $quantity;
        $this->sealing_allowed = $sealing_allowed;
        $this->sku = $sku;
        $this->weight = $weight;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['imei'] ?? [],
            $data['is_blr_traceable'] ?? null,
            $data['is_marketplace_buyout'] ?? null,
            $data['name'] ?? null,
            $data['offer_id'] ?? null,
            isset($data['price']) ? PriceDTO::fromArray($data['price']) : null,
            $data['product_color'] ?? null,
            $data['quantity'] ?? null,
            $data['sealing_allowed'] ?? null,
            $data['sku'] ?? null,
            $data['weight'] ?? null
        );
    }
}
