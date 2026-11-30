<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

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

    /**
     * Подменный контактный телефон получателя.
     * @var string|null
     */
    public ?string $phone;

    /**
     * Добавочный номер телефона получателя, вводится в тональном режиме. Только для отправлений realFBS со службами доставки
     * @var string|null
     */
    public ?string $pin;

    /**
     *
     * @param string|null $name
     * @param string|null $phone
     * @param string|null $pin
     */
    function __construct(?string $name, ?string $phone, ?string $pin) {
        $this->name = $name;
        $this->phone = $phone;
        $this->pin = $pin;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'] ?? null,
            $data['phone'] ?? null,
            $data['pin'] ?? null
        );
    }



}
