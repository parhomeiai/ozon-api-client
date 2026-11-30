<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Период, в который последний раз изменялся статус отправления.
 */
class LastChangedStatusDate
{
    /**
     * Дата начала периода.
     * @var string|null
     */
    public ?string $from = null;

    /**
     * Дата окончания периода.
     * @var string|null
     */
    public ?string $to = null;

    function __construct(?string $from, ?string $to) {
        $this->from = $from;
        $this->to = $to;
    }

    /**
     *
     * @return array
     */
    public function toArray(): array
    {
        return array_filter([
            'from' => $this->from,
            'to' => $this->to,
        ], fn($v) => $v !== null);
    }
}
