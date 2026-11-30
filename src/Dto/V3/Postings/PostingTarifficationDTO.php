<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация по тарификации отгрузки.
 */
class PostingTarifficationDTO
{
    /**
     * Текущий процент тарификации.
     * @var float|null
     */
    public ?float $current_tariff_rate;

    /**
     * Тип тарификации — скидка или надбавка
     * @var string|null
     */
    public ?string $current_tariff_type;

    /**
     * Текущая сумма скидки или надбавки.
     * @var string|null
     */
    public ?string $current_tariff_charge;

    /**
     * Валюта суммы.
     * @var string|null
     */
    public ?string $current_tariff_charge_currency_code;

    /**
     * Процент, по которому будет тарифицироваться отправление через время из параметра next_tariff_starts_at
     * @var float|null
     */
    public ?float $next_tariff_rate;

    /**
     * Тип тарификации через время из параметра next_tariff_starts_at — скидка или надбавка.
     * @var string|null
     */
    public ?string $next_tariff_type;

    /**
     * Скидка или надбавка через время из параметра next_tariff_starts_at
     * @var string|null
     */
    public ?string $next_tariff_charge;

    /**
     * Дата и время, когда начнёт применяться новый тариф.
     * @var string|null
     */
    public ?string $next_tariff_starts_at;

    /**
     * Валюта суммы.
     * @var string|null
     */
    public ?string $next_tariff_charge_currency_code;

    /**
     *
     * @param float|null $current_tariff_rate
     * @param string|null $current_tariff_type
     * @param string|null $current_tariff_charge
     * @param string|null $current_tariff_charge_currency_code
     * @param float|null $next_tariff_rate
     * @param string|null $next_tariff_type
     * @param string|null $next_tariff_charge
     * @param string|null $next_tariff_starts_at
     * @param string|null $next_tariff_charge_currency_code
     */
    function __construct(?float $current_tariff_rate, ?string $current_tariff_type, ?string $current_tariff_charge, ?string $current_tariff_charge_currency_code, ?float $next_tariff_rate, ?string $next_tariff_type, ?string $next_tariff_charge, ?string $next_tariff_starts_at, ?string $next_tariff_charge_currency_code) {
        $this->current_tariff_rate = $current_tariff_rate;
        $this->current_tariff_type = $current_tariff_type;
        $this->current_tariff_charge = $current_tariff_charge;
        $this->current_tariff_charge_currency_code = $current_tariff_charge_currency_code;
        $this->next_tariff_rate = $next_tariff_rate;
        $this->next_tariff_type = $next_tariff_type;
        $this->next_tariff_charge = $next_tariff_charge;
        $this->next_tariff_starts_at = $next_tariff_starts_at;
        $this->next_tariff_charge_currency_code = $next_tariff_charge_currency_code;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['current_tariff_rate'] ?? null,
            $data['current_tariff_type'] ?? null,
            $data['current_tariff_charge'] ?? null,
            $data['current_tariff_charge_currency_code'] ?? null,
            $data['next_tariff_rate'] ?? null,
            $data['next_tariff_type'] ?? null,
            $data['next_tariff_charge'] ?? null,
            $data['next_tariff_starts_at'] ?? null,
            $data['next_tariff_charge_currency_code'] ?? null
        );
    }



}
