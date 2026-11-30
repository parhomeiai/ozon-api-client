<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Информация об адресе доставки.
 */
class PostingCustomerAddressDTO
{

    /**
     * Адрес в текстовом формате
     * @var string|null
     */
    public ?string $address_tail;

    /**
     * Город доставки.
     * @var string|null
     */
    public ?string $city;

    /**
     * Комментарий к заказу
     * @var string|null
     */
    public ?string $comment;

    /**
     * Страна доставки.
     * @var string|null
     */
    public ?string $country;

    /**
     * Район доставки
     * @var string|null
     */
    public ?string $district;

    /**
     * Широта
     * @var float|null
     */
    public ?float $latitude;

    /**
     * Долгота
     * @var float|null
     */
    public ?float $longitude;

    /**
     * Код пункта выдачи заказов 3PL-провайдера.
     * @var string|null
     */
    public ?string $provider_pvz_code;

    /**
     * Код пункта выдачи заказов
     * @var int|null
     */
    public ?int $pvz_code;

    /**
     * Регион доставки.
     * @var string|null
     */
    public ?string $region;

    /**
     * Почтовый индекс получателя.
     * @var string|null
     */
    public ?string $zip_code;

    /**
     *
     * @param string|null $address_tail
     * @param string|null $city
     * @param string|null $comment
     * @param string|null $country
     * @param string|null $district
     * @param float|null $latitude
     * @param float|null $longitude
     * @param string|null $provider_pvz_code
     * @param int|null $pvz_code
     * @param string|null $region
     * @param string|null $zip_code
     */
    function __construct(?string $address_tail, ?string $city, ?string $comment, ?string $country, ?string $district, ?float $latitude, ?float $longitude, ?string $provider_pvz_code, ?int $pvz_code, ?string $region, ?string $zip_code) {
        $this->address_tail = $address_tail;
        $this->city = $city;
        $this->comment = $comment;
        $this->country = $country;
        $this->district = $district;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->provider_pvz_code = $provider_pvz_code;
        $this->pvz_code = $pvz_code;
        $this->region = $region;
        $this->zip_code = $zip_code;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['address_tail'] ?? null,
            $data['city'] ?? null,
            $data['comment'] ?? null,
            $data['country'] ?? null,
            $data['district'] ?? null,
            $data['latitude'] ?? null,
            $data['longitude'] ?? null,
            $data['provider_pvz_code'] ?? null,
            $data['pvz_code'] ?? null,
            $data['region'] ?? null,
            $data['zip_code'] ?? null
        );
    }



}
