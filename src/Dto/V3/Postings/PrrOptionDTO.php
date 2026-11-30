<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация об услуге погрузочно-разгрузочных работ. Актуально для КГТ-отправлений с доставкой силами продавца или интегрированной службой.
 */
class PrrOptionDTO
{

    /**
     * Код услуги погрузочно-разгрузочных работ
     * @var string|null
     */
    public ?string $code;

    /**
     * Стоимость услуги, которую Ozon компенсирует продавцу.
     * @var string|null
     */
    public ?string $price;

    /**
     * Валюта
     * @var string|null
     */
    public ?string $currency_code;

    /**
     * Этаж, на который нужно поднять товар.
     * @var string|null
     */
    public ?string $floor;

    /**
     *
     * @param string|null $code
     * @param string|null $price
     * @param string|null $currency_code
     * @param string|null $floor
     */
    function __construct(?string $code, ?string $price, ?string $currency_code, ?string $floor) {
        $this->code = $code;
        $this->price = $price;
        $this->currency_code = $currency_code;
        $this->floor = $floor;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['code'] ?? null,
            $data['price'] ?? null,
            $data['currency_code'] ?? null,
            $data['floor'] ?? null
        );
    }

}
