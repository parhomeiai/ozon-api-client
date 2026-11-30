<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Информация о стоимости товара, размере скидки, выплате и комиссии.
 */
class PostingFinancialDataProductDTO
{

    /**
     * Список акций.
     * @var array|null
     */
    public ?array $actions;

    /**
     * Комиссия за товар.
     * @var PriceDTO|null
     */
    public ?PriceDTO $commission;

    /**
     * Цена товара.
     * @var PriceDTO|null
     */
    public ?PriceDTO $customer_price;

    /**
     * Цена до учёта скидок. На карточке товара отображается зачёркнутой
     * @var float|null
     */
    public ?float $old_price;

    /**
     * Выплата продавцу
     * @var float|null
     */
    public ?float $payout;

    /**
     * Цена товара с учётом акций, кроме акций за счёт Ozon.
     * @var float|null
     */
    public ?float $price;

    /**
     * Идентификатор товара в системе Ozon — SKU
     * @var int|null
     */
    public ?int $product_id;

    /**
     * Количество товара в отправлении.
     * @var int|null
     */
    public ?int $quantity;

    /**
     * Процент скидки.
     * @var float|null
     */
    public ?float $total_discount_percent;

    /**
     * Сумма скидки
     * @var float|null
     */
    public ?float $total_discount_value;

    /**
     *
     * @param array|null $actions
     * @param PriceDTO|null $commission
     * @param PriceDTO|null $customer_price
     * @param float|null $old_price
     * @param float|null $payout
     * @param float|null $price
     * @param int|null $product_id
     * @param int|null $quantity
     * @param float|null $total_discount_percent
     * @param float|null $total_discount_value
     */
    function __construct(?array $actions, ?PriceDTO $commission, ?PriceDTO $customer_price, ?float $old_price, ?float $payout, ?float $price, ?int $product_id, ?int $quantity, ?float $total_discount_percent, ?float $total_discount_value) {
        $this->actions = $actions;
        $this->commission = $commission;
        $this->customer_price = $customer_price;
        $this->old_price = $old_price;
        $this->payout = $payout;
        $this->price = $price;
        $this->product_id = $product_id;
        $this->quantity = $quantity;
        $this->total_discount_percent = $total_discount_percent;
        $this->total_discount_value = $total_discount_value;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['actions'] ?? null,
            $data['commission'] ? PriceDTO::fromArray($data['commission']) : null,
            $data['customer_price'] ? PriceDTO::fromArray($data['customer_price']) : null,
            $data['old_price'] ?? null,
            $data['payout'] ?? null,
            $data['price'] ?? null,
            $data['product_id'] ?? null,
            $data['quantity'] ?? null,
            $data['total_discount_percent'] ?? null,
            $data['total_discount_value'] ?? null
        );
    }

}
