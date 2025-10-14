<?php
$viewdefs['EmailTemplates'] = 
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
            'label' => 'LBL_PANEL_1',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'name',
                'label' => 'LBL_NAME',
                'link' => true,
                'default' => true,
                'enabled' => true,
              ),
              1 => 
              array (
                'name' => 'type',
                'label' => 'LBL_TYPE',
                'link' => false,
                'default' => true,
                'enabled' => true,
              ),
              2 => 
              array (
                'name' => 'description',
                'default' => true,
                'sortable' => false,
                'label' => 'LBL_DESCRIPTION',
                'enabled' => true,
              ),
              3 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_LIST_ASSIGNED_USER',
                'default' => true,
                'enabled' => true,
              ),
              4 => 
              array (
                'name' => 'date_modified',
                'label' => 'LBL_DATE_MODIFIED',
                'default' => true,
                'readonly' => true,
                'enabled' => true,
              ),
              5 => 
              array (
                'name' => 'date_entered',
                'label' => 'LBL_DATE_ENTERED',
                'default' => true,
                'readonly' => true,
                'enabled' => true,
              ),
              6 => 
              array (
                'name' => 'brand_c',
                'label' => 'LBL_BRAND',
                'enabled' => true,
                'readonly' => false,
                'default' => false,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
