<?php
$module_name = 'RQ_Rate_Quote';
$_module_name = 'rq_rate_quote';
$viewdefs[$module_name] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'list' => 
      array (
        'panels' => 
        array (
          0 => 
          array (
            'label' => 'LBL_PANEL_DEFAULT',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'name',
                'label' => 'LBL_ACCOUNT_NAME',
                'link' => true,
                'default' => true,
                'enabled' => true,
              ),
              1 => 
              array (
                'name' => 'first_name_c',
                'label' => 'LBL_FIRST_NAME',
                'enabled' => true,
                'default' => true,
              ),
              2 => 
              array (
                'name' => 'last_name_c',
                'label' => 'LBL_LAST_NAME',
                'enabled' => true,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'membership_type_c',
                'label' => 'LBL_MEMBERSHIP_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'payment_frequency_c',
                'label' => 'LBL_PAYMENT_FREQUENCY',
                'enabled' => true,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'ancillary_setcode_c',
                'label' => 'LBL_ANCILLARY_SETCODE',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'hospital_setcode_c',
                'label' => 'LBL_HOSPITAL_SETCODE',
                'enabled' => true,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'product_rate_code_c',
                'label' => 'LBL_PRODUCT_RATE_CODE',
                'enabled' => true,
                'default' => true,
              ),
              8 => 
              array (
                'name' => 'hospital_set_rate_c',
                'label' => 'LBL_HOSPITAL_SET_RATE',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => true,
              ),
              9 => 
              array (
                'name' => 'ancillary_set_rate_c',
                'label' => 'LBL_ANCILLARY_SET_RATE',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => true,
              ),
              10 => 
              array (
                'name' => 'total_rate_c',
                'label' => 'LBL_TOTAL_RATE',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => true,
              ),
              11 => 
              array (
                'name' => 'status_c',
                'label' => 'LBL_STATUS',
                'enabled' => true,
                'default' => true,
              ),
              12 => 
              array (
                'name' => 'team_name',
                'label' => 'LBL_TEAM',
                'default' => true,
                'enabled' => true,
              ),
              13 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'default' => true,
                'enabled' => true,
              ),
              14 => 
              array (
                'name' => 'date_modified',
                'enabled' => true,
                'default' => true,
              ),
              15 => 
              array (
                'name' => 'date_entered',
                'enabled' => true,
                'default' => true,
              ),
              16 => 
              array (
                'name' => 'rq_rate_quote_type',
                'label' => 'LBL_TYPE',
                'default' => false,
                'enabled' => true,
              ),
              17 => 
              array (
                'name' => 'industry',
                'label' => 'LBL_INDUSTRY',
                'default' => false,
                'enabled' => true,
              ),
              18 => 
              array (
                'name' => 'annual_revenue',
                'label' => 'LBL_ANNUAL_REVENUE',
                'default' => false,
                'enabled' => true,
              ),
              19 => 
              array (
                'name' => 'brand_select_c',
                'label' => 'LBL_BRAND_SELECT',
                'enabled' => true,
                'readonly' => true,
                'default' => false,
              ),
              20 => 
              array (
                'name' => 'billing_address_city',
                'label' => 'LBL_CITY',
                'default' => false,
                'enabled' => true,
              ),
              21 => 
              array (
                'name' => 'phone_office',
                'label' => 'LBL_PHONE',
                'default' => false,
                'enabled' => true,
              ),
              22 => 
              array (
                'name' => 'top_cover_hospital_c',
                'label' => 'LBL_TOP_COVER_HOSPITAL',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => false,
              ),
              23 => 
              array (
                'name' => 'total_monthly_c',
                'label' => 'LBL_TOTAL_MONTHLY',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => false,
              ),
              24 => 
              array (
                'name' => 'total_annually_c',
                'label' => 'LBL_TOTAL_ANNUALLY',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => false,
              ),
              25 => 
              array (
                'name' => 'email',
                'label' => 'LBL_ANY_EMAIL',
                'link' => true,
                'default' => false,
                'enabled' => true,
              ),
              26 => 
              array (
                'name' => 'essential_extras_c',
                'label' => 'LBL_ESSENTIAL_EXTRAS',
                'enabled' => true,
                'related_fields' => 
                array (
                  0 => 'currency_id',
                  1 => 'base_rate',
                ),
                'currency_format' => true,
                'default' => false,
              ),
              27 => 
              array (
                'name' => 'phone_fax',
                'label' => 'LBL_PHONE_FAX',
                'default' => false,
                'enabled' => true,
              ),
              28 => 
              array (
                'name' => 'billing_address_street',
                'label' => 'LBL_BILLING_ADDRESS_STREET',
                'default' => false,
                'enabled' => true,
              ),
              29 => 
              array (
                'name' => 'billing_address_state',
                'label' => 'LBL_BILLING_ADDRESS_STATE',
                'default' => false,
                'enabled' => true,
              ),
              30 => 
              array (
                'name' => 'billing_address_postalcode',
                'label' => 'LBL_BILLING_ADDRESS_POSTALCODE',
                'default' => false,
                'enabled' => true,
              ),
              31 => 
              array (
                'name' => 'billing_address_country',
                'label' => 'LBL_BILLING_ADDRESS_COUNTRY',
                'default' => false,
                'enabled' => true,
              ),
              32 => 
              array (
                'name' => 'shipping_address_street',
                'label' => 'LBL_SHIPPING_ADDRESS_STREET',
                'default' => false,
                'enabled' => true,
              ),
              33 => 
              array (
                'name' => 'shipping_address_city',
                'label' => 'LBL_SHIPPING_ADDRESS_CITY',
                'default' => false,
                'enabled' => true,
              ),
              34 => 
              array (
                'name' => 'shipping_address_state',
                'label' => 'LBL_SHIPPING_ADDRESS_STATE',
                'default' => false,
                'enabled' => true,
              ),
              35 => 
              array (
                'name' => 'shipping_address_postalcode',
                'label' => 'LBL_SHIPPING_ADDRESS_POSTALCODE',
                'default' => false,
                'enabled' => true,
              ),
              36 => 
              array (
                'name' => 'shipping_address_country',
                'label' => 'LBL_SHIPPING_ADDRESS_COUNTRY',
                'default' => false,
                'enabled' => true,
              ),
              37 => 
              array (
                'name' => 'phone_alternate',
                'label' => 'LBL_PHONE_ALT',
                'default' => false,
                'enabled' => true,
              ),
              38 => 
              array (
                'name' => 'website',
                'label' => 'LBL_WEBSITE',
                'default' => false,
                'enabled' => true,
              ),
              39 => 
              array (
                'name' => 'ownership',
                'label' => 'LBL_OWNERSHIP',
                'default' => false,
                'enabled' => true,
              ),
              40 => 
              array (
                'name' => 'employees',
                'label' => 'LBL_EMPLOYEES',
                'default' => false,
                'enabled' => true,
              ),
              41 => 
              array (
                'name' => 'ticker_symbol',
                'label' => 'LBL_TICKER_SYMBOL',
                'default' => false,
                'enabled' => true,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
