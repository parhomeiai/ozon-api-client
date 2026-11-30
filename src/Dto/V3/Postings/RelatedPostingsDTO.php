<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Связанные отправления.
 */
class RelatedPostingsDTO
{

    /**
     * Список номеров связанных отправлений.
     * @var array|null
     */
    public ?array $related_posting_numbers;

    /**
     *
     * @param array|null $related_posting_numbers
     */
    function __construct(?array $related_posting_numbers) {
        $this->related_posting_numbers = $related_posting_numbers;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['related_posting_numbers'] ?? []
        );
    }

}
