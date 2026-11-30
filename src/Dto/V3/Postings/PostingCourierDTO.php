<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Данные о курьере.
 */
class PostingCourierDTO
{
    /**
     * Модель автомобиля.
     * @var string|null
     */
    public ?string $car_model;

    /**
     * Номер автомобиля.
     * @var string|null
     */
    public ?string $car_number;

    /**
     * Полное имя курьера.
     * @var string|null
     */
    public ?string $name;

    /**
     * Телефон курьера.
     * @var string|null
     */
    public ?string $phone;

    /**
     *
     * @param string|null $car_model
     * @param string|null $car_number
     * @param string|null $name
     * @param string|null $phone
     */
    function __construct(?string $car_model, ?string $car_number, ?string $name, ?string $phone) {
        $this->car_model = $car_model;
        $this->car_number = $car_number;
        $this->name = $name;
        $this->phone = $phone;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['car_model'] ?? null,
            $data['car_number'] ?? null,
            $data['name'] ?? null,
            $data['phone'] ?? null
        );
    }
}
