<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 *
 */
class AdditionalDataDTO
{

    /**
     * @var string|null
     */
    public ?string $key;

    /**
     * @var string|null
     */
    public ?string $value;

    /**
     *
     * @param string|null $key
     * @param string|null $value
     */
    function __construct(?string $key, ?string $value) {
        $this->key = $key;
        $this->value = $value;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['key'] ?? null,
            $data['inn'] ?? null
        );
    }

}
