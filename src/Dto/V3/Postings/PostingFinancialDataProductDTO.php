<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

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
     * Валюта ваших цен. Cовпадает с валютой, которая установлена в настройках личного кабинета
     * @var string|null
     */
    public ?string $currency_code;

    /**
     * Код валюты покупателя.
     * @var string|null
     */
    public ?string $customer_currency_code;

    /**
     * Размер комиссии за товар
     * @var float|null
     */
    public ?float $commission_amount;

    /**
     * Процент комиссии.
     * @var int|null
     */
    public ?int $commission_percent;

    /**
     * Код валюты, в которой рассчитывались комиссии.
     * @var string|null
     */
    public ?string $commissions_currency_code;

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
     * @param string|null $currency_code
     * @param string|null $customer_currency_code
     * @param float|null $commission_amount
     * @param int|null $commission_percent
     * @param string|null $commissions_currency_code
     * @param float|null $old_price
     * @param float|null $payout
     * @param float|null $price
     * @param int|null $product_id
     * @param int|null $quantity
     * @param float|null $total_discount_percent
     * @param float|null $total_discount_value
     */
    function __construct(?array $actions, ?string $currency_code, ?string $customer_currency_code, ?float $commission_amount, ?int $commission_percent, ?string $commissions_currency_code, ?float $old_price, ?float $payout, ?float $price, ?int $product_id, ?int $quantity, ?float $total_discount_percent, ?float $total_discount_value) {
        $this->actions = $actions;
        $this->currency_code = $currency_code;
        $this->customer_currency_code = $customer_currency_code;
        $this->commission_amount = $commission_amount;
        $this->commission_percent = $commission_percent;
        $this->commissions_currency_code = $commissions_currency_code;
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
            $data['currency_code'] ?? null,
            $data['customer_currency_code'] ?? null,
            $data['commission_amount'] ?? null,
            $data['commission_percent'] ?? null,
            $data['commissions_currency_code'] ?? null,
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
