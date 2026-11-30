<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Информация о заказе с внешней платформы
 */
class PostingExternalOrderDTO
{
    /**
     * true, если заказ с внешней платформы.
     * @var bool|null
     */
    public ?bool $is_external;

    /**
     * Название платформы, с которой сделали заказ.
     * @var string|null
     */
    public ?string $platform_name;

    /**
     *
     * @param bool|null $is_external
     * @param string|null $platform_name
     */
    function __construct(?bool $is_external, ?string $platform_name) {
        $this->is_external = $is_external;
        $this->platform_name = $platform_name;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['is_external'] ?? null,
            $data['platform_name'] ?? null
        );
    }

}
