<?php
$module_name = 'PerfI_Performance_Insights';
$viewdefs[$module_name] = 
array (
  'mobile' => 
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
                'name' => 'viewing_order_c',
                'label' => 'LBL_VIEWING_ORDER',
                'enabled' => true,
                'default' => true,
              ),
              1 => 
              array (
                'name' => 'name',
                'label' => 'LBL_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
              ),
              2 => 
              array (
                'name' => 'description',
                'label' => 'LBL_DESCRIPTION',
                'enabled' => true,
                'sortable' => false,
                'default' => true,
              ),
              3 => 
              array (
                'name' => 'video_link',
                'label' => 'LBL_VIDEO_LINK',
                'enabled' => true,
                'default' => true,
              ),
              4 => 
              array (
                'name' => 'video_password_c',
                'label' => 'LBL_VIDEO_PASSWORD',
                'enabled' => true,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'resource_type',
                'label' => 'LBL_RESOURCE_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'material_type_c',
                'label' => 'LBL_MATERIAL_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'parent_name',
                'label' => 'LBL_FLEX_RELATE',
                'enabled' => true,
                'id' => 'PARENT_ID',
                'link' => true,
                'sortable' => false,
                'default' => true,
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
