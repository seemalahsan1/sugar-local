<?php
$module_name = 'PerfI_Performance_Insights';
$viewdefs[$module_name] = 
array (
  'mobile' => 
  array (
    'view' => 
    array (
      'edit' => 
      array (
        'templateMeta' => 
        array (
          'maxColumns' => '1',
          'widths' => 
          array (
            0 => 
            array (
              'label' => '10',
              'field' => '30',
            ),
            1 => 
            array (
              'label' => '10',
              'field' => '30',
            ),
          ),
          'useTabs' => false,
        ),
        'panels' => 
        array (
          0 => 
          array (
            'label' => 'LBL_PANEL_DEFAULT',
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_PANEL_DEFAULT',
            'columns' => '1',
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 'name',
              1 => 
              array (
                'name' => 'viewing_order_c',
                'label' => 'LBL_VIEWING_ORDER',
              ),
              2 => 
              array (
                'name' => 'description',
                'comment' => 'Full text of the note',
                'label' => 'LBL_DESCRIPTION',
              ),
              3 => 
              array (
                'name' => 'video_link',
                'label' => 'LBL_VIDEO_LINK',
              ),
              4 => 
              array (
                'name' => 'video_password_c',
                'label' => 'LBL_VIDEO_PASSWORD',
              ),
              5 => 
              array (
                'name' => 'resource_type',
                'label' => 'LBL_RESOURCE_TYPE',
              ),
              6 => 
              array (
                'name' => 'material_type_c',
                'label' => 'LBL_MATERIAL_TYPE',
              ),
              7 => 
              array (
                'name' => 'sugar_module_focus',
                'label' => 'LBL_SUGAR_MODULE_FOCUS',
              ),
              8 => 
              array (
                'name' => 'parent_name',
                'studio' => 'visible',
                'label' => 'LBL_FLEX_RELATE',
              ),
              9 => 'team_name',
              10 => 'assigned_user_name',
            ),
          ),
        ),
      ),
    ),
  ),
);
