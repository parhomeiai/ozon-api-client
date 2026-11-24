<?php

namespace Escorp\OzonApiClient\Dto\Postings;

/**
 * Этап тарификации
 */
class PostingTarifficationStepDTO
{
    /**
     * Минимальная скидка или надбавка.
     * @var PriceDTO|null
     */
    public ?PriceDTO $min_charge;

    /**
     * Скидка или надбавка
     * @var PriceDTO|null
     */
    public ?PriceDTO $tariff_charge;

    /**
     * Дата и время окончания этапа тарификации. После этой даты автоматически применяется следующий этап.
     * @var string|null
     */
    public ?string $tariff_deadline_at;

    /**
     * Процент скидки или надбавки
     * @var float|null
     */
    public ?float $tariff_rate;

    /**
     * Тип тарификации.
     * @var string|null
     */
    public ?string $tariff_type;

    /**
     *
     * @param PriceDTO|null $min_charge
     * @param PriceDTO|null $tariff_charge
     * @param string|null $tariff_deadline_at
     * @param float|null $tariff_rate
     * @param string|null $tariff_type
     */
    function __construct(?PriceDTO $min_charge, ?PriceDTO $tariff_charge, ?string $tariff_deadline_at, ?float $tariff_rate, ?string $tariff_type) {
        $this->min_charge = $min_charge;
        $this->tariff_charge = $tariff_charge;
        $this->tariff_deadline_at = $tariff_deadline_at;
        $this->tariff_rate = $tariff_rate;
        $this->tariff_type = $tariff_type;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['min_charge'] ? PriceDTO::fromArray($data['min_charge']) : null,
            $data['tariff_charge'] ? PriceDTO::fromArray($data['tariff_charge']) : null,
            $data['tariff_deadline_at'] ?? null,
            $data['tariff_rate'] ?? null,
            $data['tariff_type'] ? PriceDTO::fromArray($data['next_tariff_charge']) : null
        );
    }



}
