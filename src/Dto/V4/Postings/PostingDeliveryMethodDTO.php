<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Информация о способе доставки
 */
class PostingDeliveryMethodDTO
{

    /**
     * Идентификатор способа доставки.
     * @var int|null
     */
    public ?int $id;

    /**
     * Название способа доставки.
     * @var string|null
     */
    public ?string $name;

    /**
     * Служба доставки.
     * @var string|null
     */
    public ?string $tpl_provider;

    /**
     * Идентификатор службы доставки.
     * @var int|null
     */
    public ?int $tpl_provider_id;

    /**
     * Название склада.
     * @var string|null
     */
    public ?string $warehouse;

    /**
     * Идентификатор склада
     * @var int|null
     */
    public ?int $warehouse_id;

    /**
     *
     * @param int|null $id
     * @param string|null $name
     * @param string|null $tpl_provider
     * @param int|null $tpl_provider_id
     * @param string|null $warehouse
     * @param int|null $warehouse_id
     */
    function __construct(?int $id, ?string $name, ?string $tpl_provider, ?int $tpl_provider_id, ?string $warehouse, ?int $warehouse_id) {
        $this->id = $id;
        $this->name = $name;
        $this->tpl_provider = $tpl_provider;
        $this->tpl_provider_id = $tpl_provider_id;
        $this->warehouse = $warehouse;
        $this->warehouse_id = $warehouse_id;
    }

                /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['name'] ?? null,
            $data['tpl_provider'] ?? null,
            $data['tpl_provider_id'] ?? null,
            $data['warehouse'] ?? null,
            $data['warehouse_id'] ?? null
        );
    }



}
