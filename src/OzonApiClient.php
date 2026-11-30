<?php

namespace Escorp\OzonApiClient;

use Escorp\OzonApiClient\Api\Common\RolesApi;
use Escorp\OzonApiClient\Api\Products\ProductApi;
use Escorp\OzonApiClient\Api\Warehouses\WarehouseApi;
use Escorp\OzonApiClient\Api\Postings\PostingsFbsApi;
use Escorp\OzonApiClient\Api\Postings\PostingProductFbsApi;

class OzonApiClient
{

    public RolesApi $rolesApi;
    public ProductApi $productApi;
    public WarehouseApi $warehouseApi;
    public PostingsFbsApi $postingsFbsApi;
    public PostingProductFbsApi $postingProductFbsApi;

    public function __construct(
        RolesApi $rolesApi,
        ProductApi $productApi,
        WarehouseApi $warehouseApi,
        PostingsFbsApi $postingsFbsApi,
        PostingProductFbsApi $postingProductFbsApi
    ) {
        $this->rolesApi = $rolesApi;
        $this->productApi = $productApi;
        $this->warehouseApi = $warehouseApi;
        $this->postingsFbsApi = $postingsFbsApi;
        $this->postingProductFbsApi = $postingProductFbsApi;
    }

    public function ping(): string
    {
        return 'Ozon API client works';
    }

    public function rolesApi(): RolesApi
    {
        return $this->rolesApi;
    }

    public function productApi(): ProductApi
    {
        return $this->productApi;
    }

    public function warehouseApi(): WarehouseApi
    {
        return $this->warehouseApi;
    }

    public function postingsFbsApi(): PostingsFbsApi
    {
        return $this->postingsFbsApi;
    }

    public function postingProductFbsApi(): PostingProductFbsApi
    {
        return $this->postingProductFbsApi;
    }
}