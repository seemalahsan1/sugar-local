<?php
$viewdefs['EmailTemplates'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'recorddashlet' => 
      array (
        'buttons' => 
        array (
          0 => 
          array (
            'type' => 'button',
            'name' => 'cancel_button',
            'label' => 'LBL_CANCEL_BUTTON_LABEL',
            'css_class' => 'btn-invisible btn-link',
            'showOn' => 'edit',
            'events' => 
            array (
              'click' => 'button:cancel_button:click',
            ),
          ),
          1 => 
          array (
            'type' => 'rowaction',
            'event' => 'button:save_button:click',
            'name' => 'save_button',
            'label' => 'LBL_SAVE_BUTTON_LABEL',
            'css_class' => 'btn btn-primary',
            'showOn' => 'edit',
            'acl_action' => 'edit',
          ),
          2 => 
          array (
            'type' => 'actiondropdown',
            'name' => 'main_dropdown',
            'primary' => true,
            'showOn' => 'view',
            'buttons' => 
            array (
              0 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:edit_button:click',
                'name' => 'edit_button',
                'label' => 'LBL_EDIT_BUTTON_LABEL',
                'acl_action' => 'edit',
              ),
            ),
          ),
          3 => 
          array (
            'name' => 'sidebar_toggle',
            'type' => 'sidebartoggle',
          ),
        ),
        'panels' => 
        array (
          0 => 
          array (
            'name' => 'panel_header',
            'header' => true,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'picture',
                'type' => 'avatar',
                'size' => 'large',
                'dismiss_label' => true,
                'readonly' => true,
              ),
            ),
          ),
          1 => 
          array (
            'name' => 'panel_body',
            'label' => 'LBL_RECORD_BODY',
            'columns' => 2,
            'placeholders' => true,
            'newTab' => false,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 'type',
              1 => 'team_name',
              2 => 
              array (
                'name' => 'description',
                'rows' => 5,
                'span' => 12,
              ),
              3 => 
              array (
                'name' => 'subject',
                'span' => 12,
              ),
              4 => 'text_only',
              5 => 'assigned_user_name',
              6 => 
              array (
                'name' => 'insert-variable',
                'type' => 'insert-variable',
                'label' => 'LBL_INSERT_VARIABLE',
                'moduleList' => 
                array (
                  0 => 
                  array (
                    'value' => 'Contacts',
                    'label' => 
                    array (
                      0 => 'Contacts',
                      1 => 'Leads',
                      2 => 'Prospects',
                    ),
                    'variable_source' => 
                    array (
                      0 => 'Contacts',
                      1 => 'Leads',
                      2 => 'Prospects',
                    ),
                    'variable_prefix' => 'contact_',
                  ),
                  1 => 
                  array (
                    'value' => 'Accounts',
                    'label' => 'LBL_ACCOUNT',
                    'variable_source' => 
                    array (
                      0 => 'Accounts',
                    ),
                    'variable_prefix' => 'account_',
                  ),
                  2 => 
                  array (
                    'value' => 'Users',
                    'label' => 'LBL_USER',
                    'variable_source' => 
                    array (
                      0 => 'Users',
                    ),
                    'variable_prefix' => 'contact_user_',
                  ),
                  3 => 
                  array (
                    'value' => 'Current User',
                    'label' => 'LBL_CURRENT_USER',
                    'variable_source' => 
                    array (
                      0 => 'Users',
                    ),
                    'variable_prefix' => 'user_',
                  ),
                  4 => 
                  array (
                    'value' => 'Cases',
                    'label' => 'LBL_CASE',
                    'variable_source' => 
                    array (
                      0 => 'Cases',
                    ),
                    'variable_prefix' => 'case_',
                  ),
                ),
                'span' => 12,
              ),
              7 => 
              array (
                'name' => 'body_set',
                'type' => 'fieldset',
                'label' => 'LBL_BODY',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'body_html',
                    'type' => 'htmleditable_tinymce',
                    'label' => 'LBL_BODY',
                    'span' => 12,
                    'tinyConfig' => 
                    array (
                      'toolbar' => 'code help | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | forecolor backcolor |  styleselect formatselect fontselect fontsizeselect | cut copy paste pastetext | search searchreplace | bullist numlist | outdent indent | ltr rtl | undo redo | link unlink anchor image | subscript superscript | charmap | table | hr removeformat | insertdatetime | sugarattachment',
                    ),
                  ),
                  1 => 
                  array (
                    'name' => 'plaintext',
                    'type' => 'show-plain-text',
                    'label' => 'LBL_SHOW_ALT_TEXT',
                    'label2' => 'LBL_HIDE_ALT_TEXT',
                  ),
                ),
                'span' => 12,
              ),
              8 => 
              array (
                'name' => 'body',
                'type' => 'text',
                'label' => 'LBL_PLAIN_TEXT',
                'rows' => 11,
                'css_class' => 'collapsed-plain-text',
                'span' => 12,
              ),
              9 => 
              array (
                'name' => 'attachments_collection',
                'type' => 'email-attachments',
                'label' => 'LBL_ATTACHMENTS',
                'max_num' => -1,
                'fields' => 
                array (
                  0 => 'name',
                  1 => 'filename',
                  2 => 'file_size',
                  3 => 'file_source',
                  4 => 'file_mime_type',
                  5 => 'file_ext',
                  6 => 'upload_id',
                ),
                'span' => 12,
              ),
              10 => 
              array (
                'name' => 'tag',
                'span' => 6,
              ),
              11 => 
              array (
                'readonly' => false,
                'name' => 'brand_c',
                'label' => 'LBL_BRAND',
                'span' => 6,
              ),
              12 => 
              array (
                'name' => 'date_modified_by',
                'readonly' => true,
                'inline' => true,
                'type' => 'fieldset',
                'label' => 'LBL_DATE_MODIFIED',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'date_modified',
                    'required' => false,
                  ),
                  1 => 
                  array (
                    'type' => 'label',
                    'default_value' => 'LBL_BY',
                  ),
                  2 => 
                  array (
                    'name' => 'modified_by_name',
                  ),
                ),
              ),
              13 => 
              array (
                'name' => 'date_entered_by',
                'readonly' => true,
                'inline' => true,
                'type' => 'fieldset',
                'label' => 'LBL_DATE_ENTERED',
                'fields' => 
                array (
                  0 => 
                  array (
                    'name' => 'date_entered',
                    'required' => false,
                  ),
                  1 => 
                  array (
                    'type' => 'label',
                    'default_value' => 'LBL_BY',
                  ),
                  2 => 
                  array (
                    'name' => 'created_by_name',
                  ),
                ),
              ),
            ),
          ),
        ),
      ),
    ),
  ),
);
