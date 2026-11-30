<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Цена
 */
class PriceDTO
{

    /**
     * Размер комиссии за товар.
     * @var float|null
     */
    public ?float $amount;

    /**
     * Код валюты, в которой рассчитывалась комиссия.
     * @var string|null
     */
    public ?string $currency;

    /**
     * Процент комиссии.
     * @var int|null
     */
    public ?int $percent;

    /**
     *
     * @param float|null $amount
     * @param string|null $currency
     * @param int|null $percent
     */
    function __construct(?float $amount, ?string $currency, ?int $percent) {
        $this->amount = $amount;
        $this->currency = $currency;
        $this->percent = $percent;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['amount'] ?? null,
            $data['currency'] ?? null,
            $data['percent'] ?? null
        );
    }

}
