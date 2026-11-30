<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

/**
 * Данные аналитики
 */
class PostingAnalyticsDataDTO
{
    /**
     * Город доставки. Только для отправлений rFBS и продавцов из СНГ.
     * @var string|null
     */
    public ?string $city;

    /**
     * Дата и время начала доставки. Только для отправлений, оформленных через Ozon Доставку.
     * @var string|null
     */
    public ?string $client_delivery_date_begin;

    /**
     * Ожидаемая дата, до которой заказ будет доставлен. Только для отправлений, оформленных через Ozon Доставку.
     * @var string|null
     */
    public ?string $client_delivery_date_end;

    /**
     * Дата и время начала доставки.
     * @var string|null
     */
    public ?string $delivery_date_begin;

    /**
     * Дата и время конца доставки.
     * @var string|null
     */
    public ?string $delivery_date_end;

    /**
     * Способ доставки.
     * @var string|null
     */
    public ?string $delivery_type;

    /**
     * true, если получатель юридическое лицо.
     * @var boolean|null
     */
    public ?boolean $is_legal;

    /**
     * true, если у получателя есть подписка Premium.
     * @var boolean|null
     */
    public ?boolean $is_premium;

    /**
     * Способ оплаты
     * @var string|null
     */
    public ?string $payment_type_group_name;

    /**
     * Регион доставки. Только для отправлений rFBS.
     * @var string|null
     */
    public ?string $region;

    /**
     * Служба доставки
     * @var string|null
     */
    public ?string $tpl_provider;

    /**
     * Идентификатор службы доставки
     * @var int|null
     */
    public ?int $tpl_provider_id;

    /**
     * Название склада отправки заказа.
     * @var string|null
     */
    public ?string $warehouse;

    /**
     * Идентификатор склада.
     * @var int|null
     */
    public ?int $warehouse_id;

    function __construct(?string $city, ?string $client_delivery_date_begin, ?string $client_delivery_date_end, ?string $delivery_date_begin, ?string $delivery_date_end, ?string $delivery_type, ?boolean $is_legal, ?boolean $is_premium, ?string $payment_type_group_name, ?string $region, ?string $tpl_provider, ?int $tpl_provider_id, ?string $warehouse, ?int $warehouse_id) {
        $this->city = $city;
        $this->client_delivery_date_begin = $client_delivery_date_begin;
        $this->client_delivery_date_end = $client_delivery_date_end;
        $this->delivery_date_begin = $delivery_date_begin;
        $this->delivery_date_end = $delivery_date_end;
        $this->delivery_type = $delivery_type;
        $this->is_legal = $is_legal;
        $this->is_premium = $is_premium;
        $this->payment_type_group_name = $payment_type_group_name;
        $this->region = $region;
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
            $data['city'] ?? null,
            $data['client_delivery_date_begin'] ?? null,
            $data['client_delivery_date_end'] ?? null,
            $data['delivery_date_begin'] ?? null,
            $data['delivery_date_end'] ?? null,
            $data['delivery_type'] ?? null,
            $data['is_legal'] ?? null,
            $data['is_premium'] ?? null,
            $data['payment_type_group_name'] ?? null,
            $data['region'] ?? null,
            $data['tpl_provider'] ?? null,
            $data['tpl_provider_id'] ?? null,
            $data['warehouse'] ?? null,
            $data['warehouse_id'] ?? null
        );
    }



}
