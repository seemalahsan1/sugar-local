<?php
$module_name = 'PerfI_Performance_Insights';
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
            'label' => 'LBL_PANEL_1',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'name',
                'label' => 'LBL_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
              ),
              1 => 
              array (
                'name' => 'viewing_order_c',
                'label' => 'LBL_VIEWING_ORDER',
                'enabled' => true,
                'default' => true,
              ),
              2 => 
              array (
                'name' => 'sugar_module_focus',
                'label' => 'LBL_SUGAR_MODULE_FOCUS',
                'enabled' => true,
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
                'name' => 'resource_type',
                'label' => 'LBL_RESOURCE_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              5 => 
              array (
                'name' => 'material_type_c',
                'label' => 'LBL_MATERIAL_TYPE',
                'enabled' => true,
                'default' => true,
              ),
              6 => 
              array (
                'name' => 'description',
                'label' => 'LBL_DESCRIPTION',
                'enabled' => true,
                'sortable' => false,
                'default' => true,
              ),
              7 => 
              array (
                'name' => 'video_password_c',
                'label' => 'LBL_VIDEO_PASSWORD',
                'enabled' => true,
                'default' => true,
              ),
              8 => 
              array (
                'name' => 'date_modified',
                'enabled' => true,
                'default' => true,
              ),
              9 => 
              array (
                'name' => 'assigned_user_name',
                'label' => 'LBL_ASSIGNED_TO_NAME',
                'default' => true,
                'enabled' => true,
                'link' => true,
              ),
              10 => 
              array (
                'name' => 'date_entered',
                'enabled' => true,
                'default' => true,
              ),
              11 => 
              array (
                'name' => 'team_name',
                'label' => 'LBL_TEAM',
                'default' => false,
                'enabled' => true,
              ),
            ),
          ),
        ),
        'orderBy' => 
        array (
          'field' => 'date_modified',
          'direction' => 'desc',
        ),
      ),
    ),
  ),
);
