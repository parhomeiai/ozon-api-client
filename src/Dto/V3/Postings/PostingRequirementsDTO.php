<?php

namespace Escorp\OzonApiClient\Dto\V3\Postings;

/**
 * Товары, для которых нужна дополнительная информация.
 */
class PostingRequirementsDTO
{

    /**
     * Список идентификаторов товаров (SKU), для которых нужно изменить страну-изготовителя. Чтобы изменить страну-изготовителя, используйте методы /v2/posting/fbs/product/country/list и /v2/posting/fbs/product/country/set.
     * @var array
     */
    public array $products_requiring_change_country;

    /**
     * Список идентификаторов товаров (SKU), для которых нужно передать информацию о стране-изготовителе. Для сборки отправления передайте информацию о стране-изготовителе для всех перечисленных товаров методом /v2/posting/fbs/product/country/set.
     * @var array
     */
    public array $products_requiring_country;

    /**
     * Список идентификаторов товаров (SKU), для которых нужно передать номера грузовой таможенной декларации (ГТД). До сборки отправления передайте для всех перечисленных товаров номер грузовой таможенной декларации или информацию о том, что номера нет, методом /v6/fbs/posting/product/exemplar/set.
     * @var array
     */
    public array $products_requiring_gtd;

    /**
     * Список идентификаторов товаров, для которых нужно передать IMEI.
     * @var array
     */
    public array $products_requiring_imei;

    /**
     * Список товаров, для которых нужно передать уникальный идентификационный номер (УИН) ювелирного изделия. До сборки отправления передайте для всех перечисленных товаров УИН методом /v6/fbs/posting/product/exemplar/set.
     * @var array
     */
    public array $products_requiring_jw_uin;

    /**
     * Список идентификаторов товаров (SKU), для которых нужно передать маркировку «Честный знак». До сборки отправления передайте для всех перечисленных товаров маркировку «Честный знак» методом /v6/fbs/posting/product/exemplar/set.
     * @var array
     */
    public array $products_requiring_mandatory_mark;

    /**
     * Список идентификаторов товаров (SKU), для которых нужно передать регистрационный номер партии товара (РНПТ). До сборки отправления передайте для всех перечисленных товаров РНПТ методом /v6/fbs/posting/product/exemplar/set.
     * @var array
     */
    public array $products_requiring_rnpt;

    /**
     * Список товаров, для которых нужно передать вес
     * @var array
     */
    public array $products_requiring_weight;

    function __construct(array $products_requiring_change_country, array $products_requiring_country, array $products_requiring_gtd, array $products_requiring_imei, array $products_requiring_jw_uin, array $products_requiring_mandatory_mark, array $products_requiring_rnpt, array $products_requiring_weight) {
        $this->products_requiring_change_country = $products_requiring_change_country;
        $this->products_requiring_country = $products_requiring_country;
        $this->products_requiring_gtd = $products_requiring_gtd;
        $this->products_requiring_imei = $products_requiring_imei;
        $this->products_requiring_jw_uin = $products_requiring_jw_uin;
        $this->products_requiring_mandatory_mark = $products_requiring_mandatory_mark;
        $this->products_requiring_rnpt = $products_requiring_rnpt;
        $this->products_requiring_weight = $products_requiring_weight;
    }

    /**
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['products_requiring_change_country'] ?? [],
            $data['products_requiring_country'] ?? [],
            $data['products_requiring_gtd'] ?? [],
            $data['products_requiring_imei'] ?? [],
            $data['products_requiring_jw_uin'] ?? [],
            $data['products_requiring_mandatory_mark'] ?? [],
            $data['products_requiring_rnpt'] ?? [],
            $data['products_requiring_weight'] ?? []
        );
    }



}
