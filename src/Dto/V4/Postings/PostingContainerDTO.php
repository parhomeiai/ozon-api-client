<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Информация о грузоместе.
 */
class PostingContainerDTO
{

    /**
     * Тип грузоместа
     * @var string|null
     */
    public ?string $cargo_type;

    /**
     * Дата создания грузоместа в часовом поясе склада
     * @var string|null
     */
    public ?string $container_date;

    /**
     * Идентификатор грузоместа.
     * @var int|null
     */
    public ?int $container_id;

    /**
     * Порядковый номер грузоместа.
     * @var int|null
     */
    public ?int $container_number;

    /**
     *
     * @param string|null $cargo_type
     * @param string|null $container_date
     * @param int|null $container_id
     * @param int|null $container_number
     */
    function __construct(?string $cargo_type, ?string $container_date, ?int $container_id, ?int $container_number) {
        $this->cargo_type = $cargo_type;
        $this->container_date = $container_date;
        $this->container_id = $container_id;
        $this->container_number = $container_number;
    }

            /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['cargo_type'] ?? null,
            $data['container_date'] ?? null,
            $data['container_id'] ?? null,
            $data['container_number'] ?? null
        );
    }



}
