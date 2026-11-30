<?php

namespace Escorp\OzonApiClient\Dto\V4\Postings;

use InvalidArgumentException;

/**
 * Остаток на складе
 */
class PostingDTO
{
    public $data;

    /**
     * Контактные данные получателя.
     * @var PostingAddresseeDTO|null
     */
    public ?PostingAddresseeDTO $addressee;

    /**
     * Данные аналитики.
     * @var PostingAnalyticsDataDTO|null
     */
    public ?PostingAnalyticsDataDTO $analytics_data;

    /**
     * Доступные действия и информация об отправлении
     * @var array
     */
    public array $available_actions;

    /**
     * Штрихкоды отправления.
     * @var PostingBarcodesDTO|null
     */
    public ?PostingBarcodesDTO $barcodes;

    /**
     * Информация об отмене
     * @var PostingCancellationDTO|null
     */
    public ?PostingCancellationDTO $cancellation;

    /**
     * Информация о покупателе.
     * @var PostingCustomerDTO|null
     */
    public ?PostingCustomerDTO $customer;

    /**
     * Информация о грузоместе.
     * @var PostingContainerDTO|null
     */
    public ?PostingContainerDTO $container;

    /**
     * Тип сортировки грузоместа
     * @var string|null
     */
    public ?string $container_sort_type;

    /**
     * Дата передачи отправления в доставку.
     * @var string|null
     */
    public ?string $delivering_date;

    /**
     * Информация о способе доставки
     * @var PostingDeliveryMethodDTO|null
     */
    public ?PostingDeliveryMethodDTO $delivery_method;

    /**
     * Схема доставки
     * @var string|null
     */
    public ?string $delivery_schema;

    /**
     * Идентификатор места назначения.
     * @var int|null
     */
    public ?int $destination_place_id;

    /**
     * Название места назначения
     * @var string|null
     */
    public ?string $destination_place_name;

    /**
     * Информация о заказе с внешней платформы.
     * @var PostingExternalOrderDTO|null
     */
    public ?PostingExternalOrderDTO $external_order;

    /**
     * Информация о стоимости товара, размере скидки, выплате и комиссии.
     * @var PostingFinancialDataDTO|null
     */
    public ?PostingFinancialDataDTO $financial_data;

    /**
     * Дата и время начала обработки отправления.
     * @var string|null
     */
    public ?string $in_process_at;

    /**
     * Процесс обработки отправления
     * @var string|null
     */
    public ?string $integration_type_flow;

    /**
     * true, если отправление доставляется методом «Самовывоз из магазина».
     * @var bool|null
     */
    public ?bool $is_click_and_collect;

    /**
     * true, если использовалась быстрая доставка Ozon Express.
     * @var bool|null
     */
    public ?bool $is_express;

    /**
     * Признак, что в отправлении есть многокоробочный товар и нужно передать количество коробок для него
     * @var bool|null
     */
    public ?bool $is_multibox;

    /**
     * true, если товар пересорт.
     * @var bool|null
     */
    public ?bool $is_presortable;

    /**
     * Юридическая информация о покупателе.
     * @var LegalInfoDTO|null
     */
    public ?LegalInfoDTO $legal_info;

    /**
     * Количество коробок, в которые упакован товар.
     * @var int|null
     */
    public ?int $multi_box_qty;

    /**
     * Список товаров с дополнительными характеристиками
     * @var PostingOptionalDTO|null
     */
    public ?PostingOptionalDTO $optional;

    /**
     * Идентификатор заказа, к которому относится отправление
     * @var int|null
     */
    public ?int $order_id;

    /**
     * Номер заказа, к которому относится отправление
     * @var string|null
     */
    public ?string $order_number;

    /**
     * Номер родительского отправления, в результате разделения которого появилось текущее
     * @var string|null
     */
    public ?string $parent_posting_number;

    /**
     * Дата и время успешной валидации кода курьера
     * @var string|null
     */
    public ?string $pickup_code_verified_at;

    /**
     * Номер отправления.
     * @var string|null
     */
    public ?string $posting_number;

    /**
     * Список товаров в отправлении.
     * @var array | PostingProductDTO[]
     */
    public array $products;

    /**
     * Код услуги погрузочно-разгрузочных работ
     * @var string|null
     */
    public ?string $prr_option;

    /**
     * Идентификатор эконом-товара
     * @var int|null
     */
    public ?int $quantum_id;

    /**
     * true, если нужно заполнить атрибуты отслеживаемости.
     * @var bool|null
     */
    public ?bool $require_blr_traceable_attrs;

    /**
     * Товары, для которых нужна дополнительная информация.
     * @var PostingRequirementsDTO|null
     */
    public ?PostingRequirementsDTO $requirements;

    /**
     * Штрихкод ScanIt товара
     * @var string|null
     */
    public ?string $scanit;

    /**
     * Дата и время, до которой нужно собрать отправление. Показываем рекомендованное время отгрузки. По истечении этого времени начнёт применяться новый тариф, информацию о нём получите в поле tariffication
     * @var string|null
     */
    public ?string $shipment_date;

    /**
     * Дата и время отгрузки без просрочки
     * @var string|null
     */
    public ?string $shipment_date_without_delay;

    /**
     * Информация о сортировочном центре, в который нужно привезти отправление
     * @var SortingCenterDTO|null
     */
    public ?SortingCenterDTO $sorting_center;

    /**
     * Статус отправления
     * @var string|null
     */
    public ?string $status;

    /**
     * Подстатус отправления
     * @var string|null
     */
    public ?string $substatus;

    /**
     * Информация по тарификации отгрузки.
     * @var PostingTarifficationDTO|null
     */
    public ?PostingTarifficationDTO $tariffication;

    /**
     * Этапы тарификации
     * @var array|null | PostingTarifficationStepDTO[]
     */
    public ?array $tariffication_steps;

    /**
     * Тип интеграции со службой доставки
     * @var string|null
     */
    public ?string $tpl_integration_type;

    /**
     * Трек-номер отправления.
     * @var string|null
     */
    public ?string $tracking_number;

    /**
     * Объёмный вес товара.
     * @var float|null
     */
    public ?float $volume_weight;


    function __construct($data, ?PostingAddresseeDTO $addressee, ?PostingAnalyticsDataDTO $analytics_data, array $available_actions, ?PostingBarcodesDTO $barcodes, ?PostingCancellationDTO $cancellation, ?PostingCustomerDTO $customer, ?PostingContainerDTO $container, ?string $container_sort_type, ?string $delivering_date, ?PostingDeliveryMethodDTO $delivery_method, ?string $delivery_schema, ?int $destination_place_id, ?string $destination_place_name, ?PostingExternalOrderDTO $external_order, ?PostingFinancialDataDTO $financial_data, ?string $in_process_at, ?string $integration_type_flow, ?bool $is_click_and_collect, ?bool $is_express, ?bool $is_multibox, ?bool $is_presortable, ?LegalInfoDTO $legal_info, ?int $multi_box_qty, ?PostingOptionalDTO $optional, ?int $order_id, ?string $order_number, ?string $parent_posting_number, ?string $pickup_code_verified_at, ?string $posting_number, array $products, ?string $prr_option, ?int $quantum_id, ?bool $require_blr_traceable_attrs, ?PostingRequirementsDTO $requirements, ?string $scanit, ?string $shipment_date, ?string $shipment_date_without_delay, ?SortingCenterDTO $sorting_center, ?string $status, ?string $substatus, ?PostingTarifficationDTO $tariffication, ?array $tariffication_steps, ?string $tpl_integration_type, ?string $tracking_number, ?float $volume_weight)
    {
        foreach ($products as $p) {
            if (!$p instanceof PostingProductDTO) {
                throw new InvalidArgumentException('products must contain PostingProductDTO');
            }
        }

        foreach ($tariffication_steps as $t) {
            if (!$t instanceof PostingTarifficationStepDTO) {
                throw new InvalidArgumentException('tariffication_steps must contain PostingTarifficationStepDTO');
            }
        }

        $this->data = $data;
        $this->addressee = $addressee;
        $this->analytics_data = $analytics_data;
        $this->available_actions = $available_actions;
        $this->barcodes = $barcodes;
        $this->cancellation = $cancellation;
        $this->customer = $customer;
        $this->container = $container;
        $this->container_sort_type = $container_sort_type;
        $this->delivering_date = $delivering_date;
        $this->delivery_method = $delivery_method;
        $this->delivery_schema = $delivery_schema;
        $this->destination_place_id = $destination_place_id;
        $this->destination_place_name = $destination_place_name;
        $this->external_order = $external_order;
        $this->financial_data = $financial_data;
        $this->in_process_at = $in_process_at;
        $this->integration_type_flow = $integration_type_flow;
        $this->is_click_and_collect = $is_click_and_collect;
        $this->is_express = $is_express;
        $this->is_multibox = $is_multibox;
        $this->is_presortable = $is_presortable;
        $this->legal_info = $legal_info;
        $this->multi_box_qty = $multi_box_qty;
        $this->optional = $optional;
        $this->order_id = $order_id;
        $this->order_number = $order_number;
        $this->parent_posting_number = $parent_posting_number;
        $this->pickup_code_verified_at = $pickup_code_verified_at;
        $this->posting_number = $posting_number;
        $this->products = $products;
        $this->prr_option = $prr_option;
        $this->quantum_id = $quantum_id;
        $this->require_blr_traceable_attrs = $require_blr_traceable_attrs;
        $this->requirements = $requirements;
        $this->scanit = $scanit;
        $this->shipment_date = $shipment_date;
        $this->shipment_date_without_delay = $shipment_date_without_delay;
        $this->sorting_center = $sorting_center;
        $this->status = $status;
        $this->substatus = $substatus;
        $this->tariffication = $tariffication;
        $this->tariffication_steps = $tariffication_steps;
        $this->tpl_integration_type = $tpl_integration_type;
        $this->tracking_number = $tracking_number;
        $this->volume_weight = $volume_weight;
    }

        /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $dataOrig = $data;
        $data = $dataOrig['result'] ?? $data;

//        dd($data);

        $products = [];
        foreach ($data['products'] ?? [] as $product) {
            $products[] = PostingProductDTO::fromArray($product);
        }

        $tarifficationSteps = [];
        foreach ($data['tariffication_steps'] ?? [] as $steps) {
            $tarifficationSteps[] = PostingTarifficationStepDTO::fromArray($steps);
        }


        return new self(
            $dataOrig,
            isset($data['addressee']) ? PostingAddresseeDTO::fromArray($data['addressee']) : null,
            isset($data['analytics_data']) ? PostingAnalyticsDataDTO::fromArray($data['analytics_data']) : null,
            $data['available_actions'] ?? [],
            isset($data['barcodes']) ? PostingBarcodesDTO::fromArray($data['barcodes']) : null,
            isset($data['cancellation']) ? PostingCancellationDTO::fromArray($data['cancellation']) : null,
            isset($data['customer']) ? PostingCustomerDTO::fromArray($data['customer']) : null,
            isset($data['container']) ? PostingContainerDTO::fromArray($data['container']) : null,
            $data['container_sort_type'] ?? null,
            $data['delivering_date'] ?? null,
            isset($data['delivery_method']) ? PostingDeliveryMethodDTO::fromArray($data['delivery_method']) : null,
            $data['delivery_schema'] ?? null,
            $data['destination_place_id'] ?? null,
            $data['destination_place_name'] ?? null,
            isset($data['external_order']) ? PostingExternalOrderDTO::fromArray($data['external_order']) : null,
            isset($data['financial_data']) ? PostingFinancialDataDTO::fromArray($data['financial_data']) : null,
            $data['in_process_at'] ?? null,
            $data['integration_type_flow'] ?? null,
            $data['is_click_and_collect'] ?? null,
            $data['is_express'] ?? null,
            $data['is_multibox'] ?? null,
            $data['is_presortable'] ?? null,
            isset($data['legal_info']) ? LegalInfoDTO::fromArray($data['legal_info']) : null,
            $data['multi_box_qty'] ?? null,
            isset($data['optional']) ? PostingOptionalDTO::fromArray($data['optional']) : null,
            $data['order_id'] ?? null,
            $data['order_number'] ?? null,
            $data['parent_posting_number'] ?? null,
            $data['pickup_code_verified_at'] ?? null,
            $data['posting_number'] ?? null,
            $products,
            $data['prr_option'] ?? null,
            $data['quantum_id'] ?? null,
            $data['require_blr_traceable_attrs'] ?? null,
            isset($data['requirements']) ? PostingRequirementsDTO::fromArray($data['requirements']) : null,
            $data['scanit'] ?? null,
            $data['shipment_date'] ?? null,
            $data['shipment_date_without_delay'] ?? null,
            isset($data['sorting_center']) ? SortingCenterDTO::fromArray($data['sorting_center']) : null,
            $data['status'] ?? null,
            $data['substatus'] ?? null,
            isset($data['tariffication']) ? PostingTarifficationDTO::fromArray($data['tariffication']) : null,
            $tarifficationSteps,
            $data['tpl_integration_type'] ?? null,
            $data['tracking_number'] ?? null,
            $data['volume_weight'] ?? null
        );
    }



}
