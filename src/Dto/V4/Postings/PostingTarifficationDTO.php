<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Информация по тарификации отгрузки.
 */
class PostingTarifficationDTO
{
    /**
     * Скидка или надбавка.
     * @var PriceDTO|null
     */
    public ?PriceDTO $current_tariff_charge;

    /**
     * Минимальная скидка или надбавка
     * @var PriceDTO|null
     */
    public ?PriceDTO $current_tariff_min_charge;

    /**
     * Процент тарификации
     * @var float|null
     */
    public ?float $current_tariff_rate;

    /**
     * Тип тарификации — скидка или надбавка
     * @var string|null
     */
    public ?string $current_tariff_type;

    /**
     * Скидка или надбавка через время из параметра next_tariff_starts_at
     * @var PriceDTO|null
     */
    public ?PriceDTO $next_tariff_charge;

    /**
     * Минимальная скидка или надбавка через время из параметра next_tariff_starts_at
     * @var PriceDTO|null
     */
    public ?PriceDTO $next_tariff_min_charge;

    /**
     * Процент, по которому будет тарифицироваться отправление через время из параметра next_tariff_starts_at
     * @var float|null
     */
    public ?float $next_tariff_rate;

    /**
     * Дата и время, когда начнёт применяться новый тариф.
     * @var string|null
     */
    public ?string $next_tariff_starts_at;

    /**
     * Тип тарификации через время из параметра next_tariff_starts_at — скидка или надбавка.
     * @var string|null
     */
    public ?string $next_tariff_type;


    function __construct(?PriceDTO $current_tariff_charge, ?PriceDTO $current_tariff_min_charge, ?float $current_tariff_rate, ?string $current_tariff_type, ?PriceDTO $next_tariff_charge, ?PriceDTO $next_tariff_min_charge, ?float $next_tariff_rate, ?string $next_tariff_starts_at, ?string $next_tariff_type) {
        $this->current_tariff_charge = $current_tariff_charge;
        $this->current_tariff_min_charge = $current_tariff_min_charge;
        $this->current_tariff_rate = $current_tariff_rate;
        $this->current_tariff_type = $current_tariff_type;
        $this->next_tariff_charge = $next_tariff_charge;
        $this->next_tariff_min_charge = $next_tariff_min_charge;
        $this->next_tariff_rate = $next_tariff_rate;
        $this->next_tariff_starts_at = $next_tariff_starts_at;
        $this->next_tariff_type = $next_tariff_type;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['current_tariff_charge']) ? PriceDTO::fromArray($data['current_tariff_charge']) : null,
            isset($data['current_tariff_min_charge']) ? PriceDTO::fromArray($data['current_tariff_min_charge']) : null,
            $data['current_tariff_rate'] ?? null,
            $data['current_tariff_type'] ?? null,
            isset($data['next_tariff_charge']) ? PriceDTO::fromArray($data['next_tariff_charge']) : null,
            isset($data['next_tariff_min_charge']) ? PriceDTO::fromArray($data['next_tariff_min_charge']) : null,
            $data['next_tariff_rate'] ?? null,
            $data['next_tariff_starts_at'] ?? null,
            $data['next_tariff_type'] ?? null,
        );
    }



}
