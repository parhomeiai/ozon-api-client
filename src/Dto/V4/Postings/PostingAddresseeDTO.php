<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Контактные данные получателя.
 */
class PostingAddresseeDTO
{
    /**
     * Имя получателя.
     * @var string|null
     */
    public ?string $name;

    function __construct(?string $name) {
        $this->name = $name;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'] ?? null
        );
    }



}
