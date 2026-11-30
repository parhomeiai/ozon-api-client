<?php

namespace Escorp\OzonApiClient\Dto\V5\Postings;

use InvalidArgumentException;

/**
 * Информация по экземпляру
 */
class ExemplarDTO
{
    /**
     * Номер грузовой таможенной декларации (ГТД)
     * @var string|null
     */
    public ?string $gtd;

    /**
     * Список контрольных идентификационных знаков (КИЗ) и других маркировок в одном экземпляре.
     * @var array | MarkDTO[]
     */
    public array $marks;

    /**
     * Регистрационный номер партии товара (РНПТ).
     * @var string|null
     */
    public ?string $rnpt;

    /**
     * Фактический вес экземпляра.
     * @var float|null
     */
    public ?float $weight;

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
     * @param string|null $gtd
     * @param array $marks
     * @param string|null $rnpt
     * @param float|null $weight
     * @param array $errors
     * @param bool|null $valid
     * @throws InvalidArgumentException
     */
    function __construct(?string $gtd, array $marks, ?string $rnpt = null, ?float $weight = null, array $errors = [], ?bool $valid = null)
    {
        foreach ($marks as $m) {
            if (!$m instanceof MarkDTO) {
                throw new InvalidArgumentException('marks must contain MarkDTO');
            }
        }

        $this->gtd = $gtd;
        $this->marks = $marks;
        $this->rnpt = $rnpt;
        $this->weight = $weight;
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
        $marks = [];
        foreach ($data['marks'] ?? [] as $mark) {
            $marks[] = MarkDTO::fromArray($mark);
        }

        return new self(
            $data['gtd'] ?? null,
            $marks,
            $data['rnpt'] ?? null,
            $data['weight'] ?? null,
            $data['errors'] ?? [],
            $data['valid'] ?? null
        );
    }

    public function toArray(): array
    {
        $marks = [];

        /**
         * @param MarkDTO $mark
         */
        foreach($this->marks as $mark){
            $marks[] = $mark->toArray();
        }

        return array_filter([
            'gtd' => $this->gtd,
            'marks' => $marks,
            'rnpt' => $this->rnpt,
            'weight' => $this->weight
        ], fn($v) => $v !== null);
    }
}
