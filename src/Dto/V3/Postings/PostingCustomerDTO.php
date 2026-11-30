<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация о покупателе.
 */
class PostingCustomerDTO
{

    /**
     * Информация об адресе доставки.
     * @var PostingCustomerAddressDTO|null
     */
    public ?PostingCustomerAddressDTO $address;

    /**
     * Идентификатор покупателя.
     * @var int|null
     */
    public ?int $customer_id;

    /**
     * Имя покупателя
     * @var string|null
     */
    public ?string $name;

    /**
     * Подменный контактный телефон покупателя
     * @var string|null
     */
    public ?string $phone;

    /**
     *
     * @param PostingCustomerAddressDTO|null $address
     * @param string|null $customer_email
     * @param int|null $customer_id
     * @param string|null $name
     * @param string|null $phone
     */
    function __construct(?PostingCustomerAddressDTO $address, ?int $customer_id, ?string $name, ?string $phone) {
        $this->address = $address;
        $this->customer_id = $customer_id;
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
            isset($data['address']) ? PostingCustomerAddressDTO::fromArray($data['address']) : null,
            $data['customer_id'] ?? null,
            $data['name'] ?? null,
            $data['phone'] ?? null
        );
    }



}
