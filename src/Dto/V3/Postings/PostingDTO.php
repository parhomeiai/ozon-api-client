<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

use InvalidArgumentException;

/**
 * Информация об отправлении.
 */
class PostingDTO
{
    public $data;

    public array $additional_data = [];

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
     * Данные о курьере.
     * @var PostingCourierDTO|null
     */
    public ?PostingCourierDTO $courier;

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
     * Стоимость доставки
     * @var string|null
     */
    public ?string $delivery_price;

    /**
     * Информация о заказе с внешней платформы.
     * @var PostingExternalOrderDTO|null
     */
    public ?PostingExternalOrderDTO $external_order;

    /**
     * Дата фактической передачи отправления в доставку.
     * @var string|null
     */
    public ?string $fact_delivery_date;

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
     * Информация по продуктам и их экземплярам.
     * @var PostingProductExemplarsDTO|null
     */
    public ?PostingProductExemplarsDTO $product_exemplars;

    /**
     * Список товаров в отправлении.
     * @var array | PostingProductDTO[]
     */
    public array $products;

    /**
     * Статус службы доставки
     * @var string|null
     */
    public ?string $provider_status;

    /**
     * Информация об услуге погрузочно-разгрузочных работ.
     * @var PrrOptionDTO|null
     */
    public ?PrrOptionDTO $prr_option;

    /**
     * Связанные отправления.
     * @var RelatedPostingsDTO|null
     */
    public ?RelatedPostingsDTO $related_postings;

    /**
     * Список номеров связанных весовых отправлений.
     * @var array|null
     */
    public ?array $related_weight_postings;

    /**
     * true, если нужно заполнить атрибуты прослеживаемости.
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
     * Предыдущий подстатус отправления.
     * @var string|null
     */
    public ?string $previous_substatus;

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
     *
     * @param type $data
     * @param array $additional_data
     * @param PostingAddresseeDTO|null $addressee
     * @param PostingAnalyticsDataDTO|null $analytics_data
     * @param array $available_actions
     * @param PostingBarcodesDTO|null $barcodes
     * @param PostingCancellationDTO|null $cancellation
     * @param PostingCourierDTO|null $courier
     * @param PostingCustomerDTO|null $customer
     * @param PostingContainerDTO|null $container
     * @param string|null $container_sort_type
     * @param string|null $delivering_date
     * @param PostingDeliveryMethodDTO|null $delivery_method
     * @param string|null $delivery_price
     * @param PostingExternalOrderDTO|null $external_order
     * @param string|null $fact_delivery_date
     * @param PostingFinancialDataDTO|null $financial_data
     * @param string|null $in_process_at
     * @param string|null $integration_type_flow
     * @param bool|null $is_express
     * @param bool|null $is_multibox
     * @param LegalInfoDTO|null $legal_info
     * @param int|null $multi_box_qty
     * @param PostingOptionalDTO|null $optional
     * @param int|null $order_id
     * @param string|null $order_number
     * @param string|null $parent_posting_number
     * @param string|null $pickup_code_verified_at
     * @param string|null $posting_number
     * @param PostingProductExemplarsDTO|null $product_exemplars
     * @param array $products
     * @param string|null $provider_status
     * @param PrrOptionDTO|null $prr_option
     * @param RelatedPostingsDTO|null $related_postings
     * @param array|null $related_weight_postings
     * @param bool|null $require_blr_traceable_attrs
     * @param PostingRequirementsDTO|null $requirements
     * @param string|null $scanit
     * @param string|null $shipment_date
     * @param string|null $shipment_date_without_delay
     * @param SortingCenterDTO|null $sorting_center
     * @param string|null $status
     * @param string|null $substatus
     * @param string|null $previous_substatus
     * @param string|null $tpl_integration_type
     * @param string|null $tracking_number
     * @param PostingTarifficationDTO|null $tariffication
     * @param array|null $tariffication_steps
     */
    function __construct($data, array $additional_data, ?PostingAddresseeDTO $addressee, ?PostingAnalyticsDataDTO $analytics_data, array $available_actions, ?PostingBarcodesDTO $barcodes, ?PostingCancellationDTO $cancellation, ?PostingCourierDTO $courier, ?PostingCustomerDTO $customer, ?PostingContainerDTO $container, ?string $container_sort_type, ?string $delivering_date, ?PostingDeliveryMethodDTO $delivery_method, ?string $delivery_price, ?PostingExternalOrderDTO $external_order, ?string $fact_delivery_date, ?PostingFinancialDataDTO $financial_data, ?string $in_process_at, ?string $integration_type_flow, ?bool $is_express, ?bool $is_multibox, ?LegalInfoDTO $legal_info, ?int $multi_box_qty, ?PostingOptionalDTO $optional, ?int $order_id, ?string $order_number, ?string $parent_posting_number, ?string $pickup_code_verified_at, ?string $posting_number, ?PostingProductExemplarsDTO $product_exemplars, array $products, ?string $provider_status, ?PrrOptionDTO $prr_option, ?RelatedPostingsDTO $related_postings, ?array $related_weight_postings, ?bool $require_blr_traceable_attrs, ?PostingRequirementsDTO $requirements, ?string $scanit, ?string $shipment_date, ?string $shipment_date_without_delay, ?SortingCenterDTO $sorting_center, ?string $status, ?string $substatus, ?string $previous_substatus, ?string $tpl_integration_type, ?string $tracking_number, ?PostingTarifficationDTO $tariffication, ?array $tariffication_steps) {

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
        $this->additional_data = $additional_data;
        $this->addressee = $addressee;
        $this->analytics_data = $analytics_data;
        $this->available_actions = $available_actions;
        $this->barcodes = $barcodes;
        $this->cancellation = $cancellation;
        $this->courier = $courier;
        $this->customer = $customer;
        $this->container = $container;
        $this->container_sort_type = $container_sort_type;
        $this->delivering_date = $delivering_date;
        $this->delivery_method = $delivery_method;
        $this->delivery_price = $delivery_price;
        $this->external_order = $external_order;
        $this->fact_delivery_date = $fact_delivery_date;
        $this->financial_data = $financial_data;
        $this->in_process_at = $in_process_at;
        $this->integration_type_flow = $integration_type_flow;
        $this->is_express = $is_express;
        $this->is_multibox = $is_multibox;
        $this->legal_info = $legal_info;
        $this->multi_box_qty = $multi_box_qty;
        $this->optional = $optional;
        $this->order_id = $order_id;
        $this->order_number = $order_number;
        $this->parent_posting_number = $parent_posting_number;
        $this->pickup_code_verified_at = $pickup_code_verified_at;
        $this->posting_number = $posting_number;
        $this->product_exemplars = $product_exemplars;
        $this->products = $products;
        $this->provider_status = $provider_status;
        $this->prr_option = $prr_option;
        $this->related_postings = $related_postings;
        $this->related_weight_postings = $related_weight_postings;
        $this->require_blr_traceable_attrs = $require_blr_traceable_attrs;
        $this->requirements = $requirements;
        $this->scanit = $scanit;
        $this->shipment_date = $shipment_date;
        $this->shipment_date_without_delay = $shipment_date_without_delay;
        $this->sorting_center = $sorting_center;
        $this->status = $status;
        $this->substatus = $substatus;
        $this->previous_substatus = $previous_substatus;
        $this->tpl_integration_type = $tpl_integration_type;
        $this->tracking_number = $tracking_number;
        $this->tariffication = $tariffication;
        $this->tariffication_steps = $tariffication_steps;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $products = [];
        foreach ($data['products'] ?? [] as $product) {
            $products[] = PostingProductDTO::fromArray($product);
        }

        $tarifficationSteps = [];
        foreach ($data['tariffication_steps'] ?? [] as $steps) {
            $tarifficationSteps[] = PostingTarifficationStepDTO::fromArray($steps);
        }


        return new self(
            $data,
            $data['additional_data'] ?? [],
            isset($data['addressee']) ? PostingAddresseeDTO::fromArray($data['addressee']) : null,
            isset($data['analytics_data']) ? PostingAnalyticsDataDTO::fromArray($data['analytics_data']) : null,
            $data['available_actions'] ?? [],
            isset($data['barcodes']) ? PostingBarcodesDTO::fromArray($data['barcodes']) : null,
            isset($data['cancellation']) ? PostingCancellationDTO::fromArray($data['cancellation']) : null,
            isset($data['courier']) ? PostingCourierDTO::fromArray($data['courier']) : null,
            isset($data['customer']) ? PostingCustomerDTO::fromArray($data['customer']) : null,
            isset($data['container']) ? PostingContainerDTO::fromArray($data['container']) : null,
            $data['container_sort_type'] ?? null,
            $data['fact_delivery_date'] ?? null,
            isset($data['delivery_method']) ? PostingDeliveryMethodDTO::fromArray($data['delivery_method']) : null,
            $data['delivery_price'] ?? null,
            isset($data['external_order']) ? PostingExternalOrderDTO::fromArray($data['external_order']) : null,
            $data['delivery_price'] ?? null,
            isset($data['financial_data']) ? PostingFinancialDataDTO::fromArray($data['financial_data']) : null,
            $data['in_process_at'] ?? null,
            $data['integration_type_flow'] ?? null,
            $data['is_express'] ?? null,
            $data['is_multibox'] ?? null,
            isset($data['legal_info']) ? LegalInfoDTO::fromArray($data['legal_info']) : null,
            $data['multi_box_qty'] ?? null,
            isset($data['optional']) ? PostingOptionalDTO::fromArray($data['optional']) : null,
            $data['order_id'] ?? null,
            $data['order_number'] ?? null,
            $data['parent_posting_number'] ?? null,
            $data['pickup_code_verified_at'] ?? null,
            $data['posting_number'] ?? null,
            isset($data['product_exemplars']) ? PostingProductExemplarsDTO::fromArray($data['product_exemplars']) : null,
            $products,
            $data['provider_status'] ?? null,
            isset($data['prr_option']) ? PrrOptionDTO::fromArray($data['prr_option']) : null,
            isset($data['related_postings']) ? RelatedPostingsDTO::fromArray($data['product_exemplars']) : null,
            $data['related_weight_postings'] ?? [],
            $data['require_blr_traceable_attrs'] ?? null,
            isset($data['requirements']) ? PostingRequirementsDTO::fromArray($data['requirements']) : null,
            $data['scanit'] ?? null,
            $data['shipment_date'] ?? null,
            $data['shipment_date_without_delay'] ?? null,
            isset($data['sorting_center']) ? SortingCenterDTO::fromArray($data['sorting_center']) : null,
            $data['status'] ?? null,
            $data['substatus'] ?? null,
            $data['previous_substatus'] ?? null,
            $data['tpl_integration_type'] ?? null,
            $data['tracking_number'] ?? null,
            isset($data['tariffication']) ? PostingTarifficationDTO::fromArray($data['tariffication']) : null,
            $tarifficationSteps
        );
    }



}
