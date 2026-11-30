<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Цена
 */
class PriceDTO
{

    /**
     * Размер комиссии за товар.
     * @var string|null
     */
    public ?string $amount;

    /**
     * Код валюты, в которой рассчитывалась комиссия.
     * @var string|null
     */
    public ?string $currency;


    /**
     *
     * @param float|null $amount
     * @param string|null $currency
     * @param int|null $percent
     */
    function __construct(?float $amount, ?string $currency) {
        $this->amount = $amount;
        $this->currency = $currency;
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
            $data['currency'] ?? null
        );
    }

}
