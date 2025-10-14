<?php
$viewdefs['Contacts'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'record' => 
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
              1 => 
              array (
                'type' => 'shareaction',
                'name' => 'share',
                'label' => 'LBL_RECORD_SHARE_BUTTON',
                'acl_action' => 'view',
              ),
              2 => 
              array (
                'type' => 'pdfaction',
                'name' => 'download-pdf',
                'label' => 'LBL_PDF_VIEW',
                'action' => 'download',
                'acl_action' => 'view',
              ),
              3 => 
              array (
                'type' => 'pdfaction',
                'name' => 'email-pdf',
                'label' => 'LBL_PDF_EMAIL',
                'action' => 'email',
                'acl_action' => 'view',
              ),
              4 => 
              array (
                'type' => 'divider',
              ),
              5 => 
              array (
                'type' => 'manage-subscription',
                'name' => 'manage_subscription_button',
                'label' => 'LBL_MANAGE_SUBSCRIPTIONS',
                'showOn' => 'view',
                'value' => 'edit',
              ),
              6 => 
              array (
                'type' => 'vcard',
                'name' => 'vcard_button',
                'label' => 'LBL_VCARD_DOWNLOAD',
                'acl_action' => 'edit',
              ),
              7 => 
              array (
                'type' => 'divider',
              ),
              8 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:find_duplicates_button:click',
                'name' => 'find_duplicates',
                'label' => 'LBL_DUP_MERGE',
                'acl_action' => 'edit',
              ),
              9 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:duplicate_button:click',
                'name' => 'duplicate_button',
                'label' => 'LBL_DUPLICATE_BUTTON_LABEL',
                'acl_module' => 'Contacts',
                'acl_action' => 'create',
              ),
              10 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:historical_summary_button:click',
                'name' => 'historical_summary_button',
                'label' => 'LBL_HISTORICAL_SUMMARY',
                'acl_action' => 'view',
              ),
              11 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:audit_button:click',
                'name' => 'audit_button',
                'label' => 'LNK_VIEW_CHANGE_LOG',
                'acl_action' => 'view',
              ),
              12 => 
              array (
                'type' => 'divider',
              ),
              13 => 
              array (
                'type' => 'rowaction',
                'event' => 'button:delete_button:click',
                'name' => 'delete_button',
                'label' => 'LBL_DELETE_BUTTON_LABEL',
                'acl_action' => 'delete',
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
              ),
              1 => 
              array (
                'name' => 'full_name',
                'label' => 'LBL_NAME',
                'dismiss_label' => true,
                'type' => 'fullname',
                'fields' => 
                array (
                  0 => 'salutation',
                  1 => 'first_name',
                  2 => 'last_name',
                ),
              ),
              2 => 
              array (
                'name' => 'favorite',
                'label' => 'LBL_FAVORITE',
                'type' => 'favorite',
                'dismiss_label' => true,
              ),
              3 => 
              array (
                'name' => 'follow',
                'label' => 'LBL_FOLLOW',
                'type' => 'follow',
                'readonly' => true,
                'dismiss_label' => true,
              ),
            ),
          ),
          1 => 
          array (
            'name' => 'panel_body',
            'label' => 'LBL_RECORD_BODY',
            'columns' => 2,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'relationship_code_c',
                'label' => 'LBL_RELATIONSHIP_CODE',
              ),
              1 => 
              array (
                'name' => 'membership_person_status_c',
                'label' => 'LBL_MEMBERSHIP_PERSON_STATUS',
              ),
              2 => 
              array (
                'name' => 'birthdate',
                'comment' => 'The birthdate of the contact',
                'label' => 'LBL_BIRTHDATE',
              ),
              3 => 
              array (
                'name' => 'age_c',
                'label' => 'LBL_AGE',
              ),
              4 => 
              array (
                'name' => 'gender_c',
                'label' => 'LBL_GENDER',
              ),
              5 => 
              array (
                'name' => 'lhc_c',
                'label' => 'LBL_LHC',
              ),
              6 => 
              array (
                'name' => 'email',
                'span' => 12,
              ),
              7 => 'phone_mobile',
              8 => 'phone_work',
              9 => 
              array (
                'name' => 'current_fund_c',
                'label' => 'LBL_CURRENT_FUND',
                'span' => 12,
              ),
              10 => 
              array (
                'name' => 'member_number_c',
                'label' => 'LBL_MEMBER_NUMBER',
                'span' => 12,
              ),
            ),
          ),
          2 => 
          array (
            'newTab' => true,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL2',
            'label' => 'LBL_RECORDVIEW_PANEL2',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'leads_contacts_1_name',
              ),
              1 => 
              array (
                'name' => 'mem_membership_contacts_name',
              ),
              2 => 
              array (
                'name' => 'membership_joining_date_c',
                'label' => 'LBL_MEMBERSHIP_JOINING_DATE',
              ),
              3 => 
              array (
              ),
              4 => 
              array (
                'name' => 'membershippersonstatusreason_c',
                'label' => 'LBL_MEMBERSHIPPERSONSTATUSREASON',
              ),
              5 => 
              array (
                'name' => 'lhcisentryageexempt_c',
                'label' => 'LBL_LHCISENTRYAGEEXEMPT',
              ),
              6 => 
              array (
                'name' => 'lhcisoverride_c',
                'label' => 'LBL_LHCISOVERRIDE',
              ),
              7 => 
              array (
                'name' => 'lhcprevioushealthfundpaidhos_c',
                'label' => 'LBL_LHCPREVIOUSHEALTHFUNDPAIDHOS',
              ),
              8 => 
              array (
                'name' => 'endstudentdate_c',
                'label' => 'LBL_ENDSTUDENTDATE',
              ),
              9 => 
              array (
                'name' => 'endchilddate_c',
                'label' => 'LBL_ENDCHILDDATE',
              ),
              10 => 
              array (
                'name' => 'isrebateapplicant_c',
                'label' => 'LBL_ISREBATEAPPLICANT',
              ),
              11 => 
              array (
                'name' => 'ischilddependant_c',
                'label' => 'LBL_ISCHILDDEPENDANT',
              ),
              12 => 
              array (
                'name' => 'concurrencytoken_c',
                'label' => 'LBL_CONCURRENCYTOKEN',
              ),
              13 => 
              array (
                'name' => 'ispreexistingailmentoverride_c',
                'label' => 'LBL_ISPREEXISTINGAILMENTOVERRIDE',
              ),
              14 => 
              array (
                'name' => 'isancillarycovervariation_c',
                'label' => 'LBL_ISANCILLARYCOVERVARIATION',
              ),
              15 => 
              array (
                'name' => 'ishospitalcovervariation_c',
                'label' => 'LBL_ISHOSPITALCOVERVARIATION',
              ),
              16 => 
              array (
                'name' => 'personeffectivedate_c',
                'label' => 'LBL_PERSONEFFECTIVEDATE',
              ),
              17 => 
              array (
                'name' => 'middlename_c',
                'label' => 'LBL_MIDDLENAME',
              ),
              18 => 
              array (
                'name' => 'medicarecardnumber_c',
                'label' => 'LBL_MEDICARECARDNUMBER',
              ),
              19 => 
              array (
                'name' => 'personalemail_c',
                'label' => 'LBL_PERSONALEMAIL',
              ),
              20 => 
              array (
                'name' => 'ispersonalemailactive_c',
                'label' => 'LBL_ISPERSONALEMAILACTIVE',
              ),
              21 => 
              array (
                'name' => 'personalemailpreferredformat_c',
                'label' => 'LBL_PERSONALEMAILPREFERREDFORMAT',
              ),
              22 => 
              array (
                'name' => 'ispersonalemailconsent_c',
                'label' => 'LBL_ISPERSONALEMAILCONSENT',
              ),
              23 => 
              array (
                'name' => 'personalemailconcurrencytoke_c',
                'label' => 'LBL_PERSONALEMAILCONCURRENCYTOKE',
              ),
              24 => 
              array (
                'name' => 'personid_c',
                'label' => 'LBL_PERSONID',
              ),
              25 => 
              array (
                'name' => 'isphonehomeactive_c',
                'label' => 'LBL_ISPHONEHOMEACTIVE',
              ),
              26 => 
              array (
                'name' => 'phonehomeconcurrencytoken_c',
                'label' => 'LBL_PHONEHOMECONCURRENCYTOKEN',
              ),
              27 => 
              array (
              ),
              28 => 
              array (
                'name' => 'ismobileactive_c',
                'label' => 'LBL_ISMOBILEACTIVE',
              ),
              29 => 
              array (
                'name' => 'mobileconcurrentsession_c',
                'label' => 'LBL_MOBILECONCURRENTSESSION',
              ),
              30 => 
              array (
                'name' => 'isphoneworkactive_c',
                'label' => 'LBL_ISPHONEWORKACTIVE',
              ),
              31 => 
              array (
                'name' => 'phoneworkconcurrencytoken_c',
                'label' => 'LBL_PHONEWORKCONCURRENCYTOKEN',
              ),
              32 => 
              array (
                'name' => 'card_number_c',
                'label' => 'LBL_CARD_NUMBER',
              ),
              33 => 
              array (
                'name' => 'expiry_month_c',
                'label' => 'LBL_EXPIRY_MONTH',
              ),
              34 => 
              array (
                'name' => 'expiry_year_c',
                'label' => 'LBL_EXPIRY_YEAR',
              ),
              35 => 
              array (
                'name' => 'issue_date_c',
                'label' => 'LBL_ISSUE_DATE',
              ),
              36 => 
              array (
                'name' => 'issue_number_c',
                'label' => 'LBL_ISSUE_NUMBER',
              ),
              37 => 
              array (
                'name' => 'card_status_c',
                'label' => 'LBL_CARD_STATUS',
              ),
              38 => 
              array (
                'name' => 'cardstatuseffectivedate_c',
                'label' => 'LBL_CARDSTATUSEFFECTIVEDATE',
              ),
              39 => 
              array (
              ),
            ),
          ),
          3 => 
          array (
            'newTab' => false,
            'panelDefault' => 'expanded',
            'name' => 'LBL_RECORDVIEW_PANEL3',
            'label' => 'LBL_RECORDVIEW_PANEL3',
            'columns' => 2,
            'labelsOnTop' => 1,
            'placeholders' => 1,
            'fields' => 
            array (
              0 => 
              array (
                'name' => 'previous_healthfund_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND',
              ),
              1 => 
              array (
                'name' => 'previous_healthfund_mem_id_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND_MEM_ID',
              ),
              2 => 
              array (
                'name' => 'previous_healthfund_join_dat_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND_JOIN_DAT',
              ),
              3 => 
              array (
                'name' => 'previous_healthfund_rate_cod_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND_RATE_COD',
              ),
            ),
          ),
          4 => 
          array (
            'columns' => 2,
            'name' => 'panel_hidden',
            'label' => 'LBL_RECORD_SHOWMORE',
            'hide' => true,
            'labelsOnTop' => true,
            'placeholders' => true,
            'newTab' => true,
            'panelDefault' => 'expanded',
            'fields' => 
            array (
              0 => 'assigned_user_name',
              1 => 'sync_contact',
              2 => 'team_name',
              3 => 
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
        'templateMeta' => 
        array (
          'useTabs' => true,
        ),
      ),
    ),
  ),
);
