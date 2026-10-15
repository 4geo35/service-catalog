<?php

return [
    // Settings
    "categoryPagePrefix" => "service-catalog",
    "servicePagePrefix" => "services",
    "useBreadcrumbs" => true,
    "catalogPageTitle" => "Услуги",
    "useH1" => true,

    "servicePerPage" => 18,
    "perCol" => 3, // 4,3,2
    "servicePerCol" => 4, // 4,3

    "useSplitPage" => false,
    "useImageOnShowPage" => true,

    "allowedBlocks" => [],

    // Forms
    "disableForm" => false,
    "availableForms" => [
        "service-request" => [
            "title" => "Заказ услуги",
            "notificationRow" => "sc::mail.rows.service-request",
            "component" => "sc-web-service-form",
            "admin" => "sc::admin.forms.service-request",
        ],
    ],
    "formExternalExceptions" => ["service-request"],

    // Models
    "customCategoryModel" => null,
    "customCategoryModelObserver" => null,

    "customServiceModel" => null,
    "customServiceModelObserver" => null,

    "customServiceRequestRecordModel" => null,

    // Controllers
    "customCatalogWebController" => null,

    "customAdminCategoryController" => null,
    "customAdminServiceController" => null,

    // Wire Components
    "customWebServiceListComponent" => null,
    "customWebServiceFormComponent" => null,

    "customAdminCategoryListComponent" => null,
    "customAdminCategoryShowComponent" => null,
    "customAdminServiceListComponent" => null,
    "customAdminServiceShowComponent" => null,

    // Facades
    "customCategoryActionsManager" => null,

    // Policy
    "categoryPolicyTitle" => "Управление категориями услуг",
    "categoryPolicy" => \GIS\ServiceCatalog\Policies\ServiceCategoryPolicy::class,
    "categoryPolicyKey" => "service_categories",

    "servicePolicyTitle" => "Управление услугами",
    "servicePolicy" => \GIS\ServiceCatalog\Policies\ServicePolicy::class,
    "servicePolicyKey" => "services",

    // Templates
    "templates" => [
        "service-category-teaser-2" => \GIS\ServiceCatalog\Templates\CategoryTeaser2::class,
        "service-category-teaser-3" => \GIS\ServiceCatalog\Templates\CategoryTeaser3::class,
        "service-category-teaser-4" => \GIS\ServiceCatalog\Templates\CategoryTeaser4::class,
        "tablet-service-category-teaser" => \GIS\ServiceCatalog\Templates\TabletCategoryTeaser::class,
        "mobile-service-category-teaser" => \GIS\ServiceCatalog\Templates\MobileCategoryTeaser::class,

        "service-category-show" => \GIS\ServiceCatalog\Templates\CategoryShow::class,
        "service-category-small" => \GIS\ServiceCatalog\Templates\CategorySmall::class,

        "service-teaser-3" => \GIS\ServiceCatalog\Templates\ServiceTeaser3::class,
        "service-teaser-4" => \GIS\ServiceCatalog\Templates\ServiceTeaser4::class,
        "tablet-service-teaser" => \GIS\ServiceCatalog\Templates\TabletServiceTeaser::class,
        "mobile-service-teaser" => \GIS\ServiceCatalog\Templates\MobileServiceTeaser::class,

        "service-show" => \GIS\ServiceCatalog\Templates\ServiceShow::class,
    ],
];
