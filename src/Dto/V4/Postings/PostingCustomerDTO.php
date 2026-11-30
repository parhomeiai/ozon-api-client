<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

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
     * Электронная почта покупателя.
     * @var string|null
     */
    public ?string $customer_email;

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
    function __construct(?PostingCustomerAddressDTO $address, ?string $customer_email, ?int $customer_id, ?string $name, ?string $phone) {
        $this->address = $address;
        $this->customer_email = $customer_email;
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
            $data['address'] ? PostingCustomerAddressDTO::fromArray($data['address']) : null,
            $data['customer_email'] ?? null,
            $data['customer_id'] ?? null,
            $data['name'] ?? null,
            $data['phone'] ?? null
        );
    }



}
