<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Товар в отправлении.
 */
class PostingProductDTO
{

    /**
     * Размеры товара.
     * @var ProductDimensionsDTO|null
     */
    public ?ProductDimensionsDTO $dimensions;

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
     * Цена товара с учётом скидок — это значение показывается на карточке товара.
     * @var string|null
     */
    public ?string $price;

    /**
     * Уникальный идентификационный номер (УИН) ювелирного изделия.
     * @var array|null
     */
    public ?array $jw_uin;

    /**
     * Валюта ваших цен. Совпадает с валютой, которая установлена в настройках личного кабинета.
     * @var string|null
     */
    public ?string $currency_code;

    /**
     * Признак прослеживаемости товара
     * @var bool|null
     */
    public ?bool $is_blr_traceable;

    /**
     * true, если Ozon выкупил товар.
     * @var bool|null
     */
    public ?bool $is_marketplace_buyout;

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
     * true, если товар весовой.
     * @var bool|null
     */
    public ?bool $is_weight_needed;

    /**
     * Максимальный вес экземпляра
     * @var float|null
     */
    public ?float $weight_max;

    /**
     * Минимальный вес экземпляра.
     * @var float|null
     */
    public ?float $weight_min;

    /**
     * Признак наличия IMEI.
     * @var bool|null
     */
    public ?bool $has_imei;

    /**
     *
     * @param ProductDimensionsDTO|null $dimensions
     * @param string|null $name
     * @param string|null $offer_id
     * @param string|null $price
     * @param array|null $jw_uin
     * @param string|null $currency_code
     * @param bool|null $is_blr_traceable
     * @param bool|null $is_marketplace_buyout
     * @param int|null $quantity
     * @param bool|null $sealing_allowed
     * @param int|null $sku
     * @param bool|null $is_weight_needed
     * @param float|null $weight_max
     * @param float|null $weight_min
     * @param bool|null $has_imei
     */
    function __construct(?ProductDimensionsDTO $dimensions, ?string $name, ?string $offer_id, ?string $price, ?array $jw_uin, ?string $currency_code, ?bool $is_blr_traceable, ?bool $is_marketplace_buyout, ?int $quantity, ?bool $sealing_allowed, ?int $sku, ?bool $is_weight_needed, ?float $weight_max, ?float $weight_min, ?bool $has_imei) {
        $this->dimensions = $dimensions;
        $this->name = $name;
        $this->offer_id = $offer_id;
        $this->price = $price;
        $this->jw_uin = $jw_uin;
        $this->currency_code = $currency_code;
        $this->is_blr_traceable = $is_blr_traceable;
        $this->is_marketplace_buyout = $is_marketplace_buyout;
        $this->quantity = $quantity;
        $this->sealing_allowed = $sealing_allowed;
        $this->sku = $sku;
        $this->is_weight_needed = $is_weight_needed;
        $this->weight_max = $weight_max;
        $this->weight_min = $weight_min;
        $this->has_imei = $has_imei;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['dimensions']) ? ProductDimensionsDTO::fromArray($data['dimensions']) : [],
            $data['name'] ?? null,
            $data['offer_id'] ?? null,
            $data['price'] ?? null,
            $data['jw_uin'] ?? [],
            $data['currency_code'] ?? null,
            $data['is_blr_traceable'] ?? null,
            $data['is_marketplace_buyout'] ?? null,
            $data['quantity'] ?? null,
            $data['sealing_allowed'] ?? null,
            $data['sku'] ?? null,
            $data['is_weight_needed'] ?? null,
            $data['weight_max'] ?? null,
            $data['weight_min'] ?? null,
            $data['has_imei'] ?? null
        );
    }
}
