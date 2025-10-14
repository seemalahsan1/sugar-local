<?php
$viewdefs['Contacts'] = 
array (
  'base' => 
  array (
    'view' => 
    array (
      'preview' => 
      array (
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
              3 => 
              array (
                'name' => 'name',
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
                'name' => 'leads_contacts_1_name',
              ),
              1 => 
              array (
                'name' => 'brand_select_c',
                'label' => 'LBL_BRAND_SELECT',
              ),
              2 => 
              array (
                'name' => 'relationship_code_c',
                'label' => 'LBL_RELATIONSHIP_CODE',
              ),
              3 => 
              array (
                'name' => 'email',
              ),
              4 => 
              array (
                'name' => 'birthdate',
                'comment' => 'The birthdate of the contact',
                'label' => 'LBL_BIRTHDATE',
              ),
              5 => 
              array (
                'name' => 'age_c',
                'label' => 'LBL_AGE',
              ),
              6 => 
              array (
                'name' => 'retained_age_based_dis_age_c',
                'label' => 'LBL_RETAINED_AGE_BASED_DIS_AGE',
              ),
              7 => 
              array (
              ),
              8 => 
              array (
                'name' => 'gender_c',
                'label' => 'LBL_GENDER',
              ),
              9 => 
              array (
                'name' => 'since_31st_age_c',
                'label' => 'LBL_SINCE_31ST_AGE',
              ),
              10 => 
              array (
                'name' => 'lhc_c',
                'label' => 'LBL_LHC',
              ),
              11 => 
              array (
                'name' => 'lhc_age_c',
                'label' => 'LBL_LHC_AGE',
              ),
              12 => 'phone_mobile',
              13 => 'phone_work',
              14 => 
              array (
                'name' => 'full_time_student_c',
                'label' => 'LBL_FULL_TIME_STUDENT',
                'type' => 'enum',
              ),
              15 => 
              array (
                'name' => 'university_name_c',
                'label' => 'LBL_UNIVERSITY_NAME',
              ),
              16 => 
              array (
                'name' => 'current_fund_info_frm_lead_c',
                'label' => 'LBL_CURRENT_FUND_INFO_FRM_LEAD',
              ),
              17 => 
              array (
              ),
              18 => 
              array (
                'name' => 'previous_healthfund_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND',
              ),
              19 => 
              array (
                'name' => 'previous_healthfund_mem_id_c',
                'label' => 'LBL_PREVIOUS_HEALTHFUND_MEM_ID',
              ),
              20 => 
              array (
                'name' => 'business_center_name',
              ),
              21 => 
              array (
              ),
              22 => 
              array (
                'name' => 'mkto_sync',
                'comment' => 'Should the Contact be synced to Marketo',
                'label' => 'LBL_MKTO_SYNC',
              ),
              23 => 
              array (
                'name' => 'mkto_lead_score',
                'comment' => NULL,
                'readonly' => true,
                'label' => 'LBL_MKTO_LEAD_SCORE',
              ),
              24 => 
              array (
                'name' => 'mkto_id',
                'comment' => 'Associated Marketo Lead ID',
                'readonly' => true,
                'label' => 'LBL_MKTO_ID',
              ),
              25 => 
              array (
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
                'name' => 'mem_membership_contacts_name',
                'span' => 12,
              ),
              1 => 
              array (
                'name' => 'membership_joining_date_c',
                'label' => 'LBL_MEMBERSHIP_JOINING_DATE',
              ),
              2 => 
              array (
              ),
              3 => 
              array (
                'name' => 'membershippersonstatusreason_c',
                'label' => 'LBL_MEMBERSHIPPERSONSTATUSREASON',
              ),
              4 => 
              array (
                'name' => 'lhcisentryageexempt_c',
                'label' => 'LBL_LHCISENTRYAGEEXEMPT',
              ),
              5 => 
              array (
                'name' => 'lhcisoverride_c',
                'label' => 'LBL_LHCISOVERRIDE',
              ),
              6 => 
              array (
                'name' => 'lhcprevioushealthfundpaidhos_c',
                'label' => 'LBL_LHCPREVIOUSHEALTHFUNDPAIDHOS',
              ),
              7 => 
              array (
                'name' => 'endstudentdate_c',
                'label' => 'LBL_ENDSTUDENTDATE',
              ),
              8 => 
              array (
                'name' => 'endchilddate_c',
                'label' => 'LBL_ENDCHILDDATE',
              ),
              9 => 
              array (
                'name' => 'isrebateapplicant_c',
                'label' => 'LBL_ISREBATEAPPLICANT',
              ),
              10 => 
              array (
                'name' => 'ischilddependant_c',
                'label' => 'LBL_ISCHILDDEPENDANT',
              ),
              11 => 
              array (
                'name' => 'concurrencytoken_c',
                'label' => 'LBL_CONCURRENCYTOKEN',
              ),
              12 => 
              array (
                'name' => 'ispreexistingailmentoverride_c',
                'label' => 'LBL_ISPREEXISTINGAILMENTOVERRIDE',
              ),
              13 => 
              array (
                'name' => 'isancillarycovervariation_c',
                'label' => 'LBL_ISANCILLARYCOVERVARIATION',
              ),
              14 => 
              array (
                'name' => 'ishospitalcovervariation_c',
                'label' => 'LBL_ISHOSPITALCOVERVARIATION',
              ),
              15 => 
              array (
                'name' => 'personeffectivedate_c',
                'label' => 'LBL_PERSONEFFECTIVEDATE',
              ),
              16 => 
              array (
                'name' => 'middlename_c',
                'label' => 'LBL_MIDDLENAME',
              ),
              17 => 
              array (
                'name' => 'medicarecardnumber_c',
                'label' => 'LBL_MEDICARECARDNUMBER',
              ),
              18 => 
              array (
                'name' => 'personalemail_c',
                'label' => 'LBL_PERSONALEMAIL',
              ),
              19 => 
              array (
                'name' => 'ispersonalemailactive_c',
                'label' => 'LBL_ISPERSONALEMAILACTIVE',
              ),
              20 => 
              array (
                'name' => 'personalemailpreferredformat_c',
                'label' => 'LBL_PERSONALEMAILPREFERREDFORMAT',
              ),
              21 => 
              array (
                'name' => 'ispersonalemailconsent_c',
                'label' => 'LBL_ISPERSONALEMAILCONSENT',
              ),
              22 => 
              array (
                'name' => 'personalemailconcurrencytoke_c',
                'label' => 'LBL_PERSONALEMAILCONCURRENCYTOKE',
              ),
              23 => 
              array (
                'name' => 'personid_c',
                'label' => 'LBL_PERSONID',
              ),
              24 => 
              array (
                'name' => 'isphonehomeactive_c',
                'label' => 'LBL_ISPHONEHOMEACTIVE',
              ),
              25 => 
              array (
                'name' => 'phonehomeconcurrencytoken_c',
                'label' => 'LBL_PHONEHOMECONCURRENCYTOKEN',
              ),
              26 => 
              array (
              ),
              27 => 
              array (
                'name' => 'ismobileactive_c',
                'label' => 'LBL_ISMOBILEACTIVE',
              ),
              28 => 
              array (
                'name' => 'mobileconcurrentsession_c',
                'label' => 'LBL_MOBILECONCURRENTSESSION',
              ),
              29 => 
              array (
                'name' => 'isphoneworkactive_c',
                'label' => 'LBL_ISPHONEWORKACTIVE',
              ),
              30 => 
              array (
                'name' => 'phoneworkconcurrencytoken_c',
                'label' => 'LBL_PHONEWORKCONCURRENCYTOKEN',
              ),
              31 => 
              array (
                'name' => 'card_number_c',
                'label' => 'LBL_CARD_NUMBER',
              ),
              32 => 
              array (
                'name' => 'expiry_month_c',
                'label' => 'LBL_EXPIRY_MONTH',
              ),
              33 => 
              array (
                'name' => 'expiry_year_c',
                'label' => 'LBL_EXPIRY_YEAR',
              ),
              34 => 
              array (
                'name' => 'issue_date_c',
                'label' => 'LBL_ISSUE_DATE',
              ),
              35 => 
              array (
                'name' => 'issue_number_c',
                'label' => 'LBL_ISSUE_NUMBER',
              ),
              36 => 
              array (
                'name' => 'card_status_c',
                'label' => 'LBL_CARD_STATUS',
              ),
              37 => 
              array (
                'name' => 'cardstatuseffectivedate_c',
                'label' => 'LBL_CARDSTATUSEFFECTIVEDATE',
              ),
              38 => 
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
                'name' => 'rebate_first_name_c',
                'label' => 'LBL_REBATE_FIRST_NAME',
              ),
              1 => 
              array (
                'name' => 'rebate_last_name_c',
                'label' => 'LBL_REBATE_LAST_NAME',
              ),
              2 => 
              array (
                'name' => 'rebate_gender_c',
                'label' => 'LBL_REBATE_GENDER',
              ),
              3 => 
              array (
                'name' => 'rebate_dependant_c',
                'label' => 'LBL_REBATE_DEPENDANT',
              ),
              4 => 
              array (
                'name' => 'rebate_dob_c',
                'label' => 'LBL_REBATE_DOB',
              ),
              5 => 
              array (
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
              4 => 
              array (
                'name' => 'hambs_person_id_c',
                'label' => 'LBL_HAMBS_PERSON_ID',
              ),
              5 => 
              array (
                'name' => 'age_group_c',
                'label' => 'LBL_AGE_GROUP',
              ),
              6 => 'portal_user_company_name',
              7 => 
              array (
                'name' => 'middle_name_c',
                'label' => 'LBL_MIDDLE_NAME',
              ),
            ),
          ),
        ),
        'templateMeta' => 
        array (
          'maxColumns' => 1,
        ),
      ),
    ),
  ),
);
