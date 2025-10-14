<?php
$module_name = 'PerfI_Performance_Insights';
$viewdefs[$module_name] = 
array (
  'mobile' => 
  array (
    'view' => 
    array (
      'detail' => 
      array (
        'templateMeta' => 
        array (
          'form' => 
          array (
            'buttons' => 
            array (
              0 => 'EDIT',
              1 => 'DUPLICATE',
              2 => 'DELETE',
            ),
          ),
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
                'name' => 'description',
                'comment' => 'Full text of the note',
                'label' => 'LBL_DESCRIPTION',
              ),
              2 => 
              array (
                'name' => 'viewing_order_c',
                'label' => 'LBL_VIEWING_ORDER',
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
              11 => 
              array (
                'name' => 'date_entered',
                'comment' => 'Date record created',
                'studio' => 
                array (
                  'portaleditview' => false,
                ),
                'readonly' => true,
                'label' => 'LBL_DATE_ENTERED',
              ),
              12 => 
              array (
                'name' => 'created_by_name',
                'readonly' => true,
                'label' => 'LBL_CREATED',
              ),
              13 => 
              array (
                'name' => 'date_modified',
                'comment' => 'Date record last modified',
                'studio' => 
                array (
                  'portaleditview' => false,
                ),
                'readonly' => true,
                'label' => 'LBL_DATE_MODIFIED',
              ),
              14 => 
              array (
                'name' => 'modified_by_name',
                'readonly' => true,
                'label' => 'LBL_MODIFIED',
              ),
              15 => 
              array (
                'name' => 'tag',
                'studio' => 
                array (
                  'portal' => false,
                  'base' => 
                  array (
                    'popuplist' => false,
                  ),
                  'mobile' => 
                  array (
                    'wirelesseditview' => true,
                    'wirelessdetailview' => true,
                  ),
                ),
                'label' => 'LBL_TAGS',
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
