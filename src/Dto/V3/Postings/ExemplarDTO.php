<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация по экземпляру
 */
class ExemplarDTO
{

    /**
     * Идентификатор экземпляра
     * @var int|null
     */
    public ?int $exemplar_id;

    /**
     * Обязательная маркировка «Честный ЗНАК».
     * @var string|null
     */
    public ?string $mandatory_mark;

    /**
     * Номер грузовой таможенной декларации (ГТД)
     * @var string|null
     */
    public ?string $gtd;

    /**
     * Признак того, что не указан номер таможенной декларации.
     * @var bool|null
     */
    public ?bool $is_gtd_absent;

    /**
     * Регистрационный номер партии товара (РНПТ).
     * @var string|null
     */
    public ?string $rnpt;

    /**
     * Признак того, что не указан регистрационный номер партии товара (РНПТ).
     * @var bool|null
     */
    public ?bool $is_rnpt_absent;

    /**
     * Номер пломбы экземпляра.
     * @var string|null
     */
    public ?string $seal_number;

    /**
     * Фактический вес экземпляра.
     * @var float|null
     */
    public ?float $weight;

    /**
     * Список IMEI мобильных устройств.
     * @var array
     */
    public array $imei;

    /**
     *
     * @param int|null $exemplar_id
     * @param string|null $mandatory_mark
     * @param string|null $gtd
     * @param bool|null $is_gtd_absent
     * @param string|null $rnpt
     * @param bool|null $is_rnpt_absent
     * @param string|null $seal_number
     * @param float|null $weight
     * @param array $imei
     */
    function __construct(?int $exemplar_id, ?string $mandatory_mark, ?string $gtd, ?bool $is_gtd_absent, ?string $rnpt, ?bool $is_rnpt_absent, ?string $seal_number, ?float $weight, array $imei) {
        $this->exemplar_id = $exemplar_id;
        $this->mandatory_mark = $mandatory_mark;
        $this->gtd = $gtd;
        $this->is_gtd_absent = $is_gtd_absent;
        $this->rnpt = $rnpt;
        $this->is_rnpt_absent = $is_rnpt_absent;
        $this->seal_number = $seal_number;
        $this->weight = $weight;
        $this->imei = $imei;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['exemplar_id'] ?? null,
            $data['mandatory_mark'] ?? null,
            $data['gtd'] ?? null,
            $data['is_gtd_absent'] ?? null,
            $data['rnpt'] ?? null,
            $data['is_rnpt_absent'] ?? null,
            $data['seal_number'] ?? null,
            $data['weight'] ?? null,
            $data['imei'] ?? [],
        );
    }

}
