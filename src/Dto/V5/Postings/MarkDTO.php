<?php

namespace Escorp\OzonApiClient\Dto\V5\Postings;

/**
 * КИЗ и другие маркировки
 */
class MarkDTO
{
    /**
     * Значение кода маркировки.
     * @var string|null
     */
    public ?string $mark;

    /**
     * Тип кода маркировки: mandatory_mark — обязательная маркировка «Честный ЗНАК»; jw_uin — уникальный идентификационный номер (УИН) ювелирного изделия; imei — IMEI мобильного устройства; seal_number — номер пломбы.
     * @var string|null
     */
    public ?string $mark_type;

    /**
     * Ошибки валидации экземпляра
     * @var string|null
     */
    public array $errors;

    /**
     *
     * @var bool|null
     */
    public ?bool $valid;

    /**
     *
     * @param string|null $mark
     * @param string|null $mark_type
     */
    function __construct(?string $mark, ?string $mark_type, array $errors = [], ?bool $valid = null)
    {
        $this->mark = $mark;
        $this->mark_type = $mark_type;
        $this->errors = $errors;
        $this->valid = $valid;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['mark'] ?? null,
            $data['mark_type'] ?? null,
            $data['errors'] ?? [],
            $data['valid'] ?? null
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'mark' => $this->mark,
            'mark_type' => $this->mark_type
        ], fn($v) => $v !== null);
    }
}
