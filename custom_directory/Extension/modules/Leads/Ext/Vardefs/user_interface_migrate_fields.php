<?php
$dictionary['Lead']['fields']['reason_for_call_c'] = array (
  'required' => false,
  'name' => 'reason_for_call_c',
  'vname' => 'LBL_REASON_FOR_CALL',
  'type' => 'enum',
  'massupdate' => true,
  'no_default' => false,
  'default' => NULL,
  'help' => 'Why have they called DHF?',
  'importable' => 'true',
  'duplicate_merge' => 'enabled',
  'duplicate_merge_dom_value' => 1,
  'audited' => true,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'calculated' => false,
  'len' => 100,
  'options' => 'ReasonForCall',
  'size' => '20',
);
$dictionary["Lead"]["fields"]["important_services_c"] = array(
    'required' => false,
    'readonly' => false,
    'name' => 'important_services_c',
    'vname' => 'LBL_IMPORTANT_SERVICES',
    'type' => 'multienum',
    'isMultiSelect' => true,
    'options' => 'Important_Services',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Speak to the important services',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'default' => '^^',
    'calculated' => false,
    'size' => '20',
);
$dictionary["Lead"]["fields"]["decision_date_c"] = array(
    'required' => false,
    'name' => 'decision_date_c',
    'vname' => 'LBL_DECISION_DATE',
    'type' => 'date',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'When are they thinking of having a decision by?',
    'importable' => 'false',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => '',
);
// $dictionary["Lead"]["fields"]["agent_lead_score_c"] = array(
//   'required' => false,
//   'readonly' => false,
//   'name' => 'agent_lead_score_c',
//   'vname' => 'LBL_AGENT_LEAD_SCORE_C',
//   'type' => 'HighLightfield',
//   'massupdate' => false,
//   'hidemassupdate' => false,
//   'no_default' => false,
//   'comments' => '',
//   'help' => 'What is the likelihood of the prospect joining?',
//   'importable' => 'true',
//   'duplicate_merge' => 'enabled',
//   'duplicate_merge_dom_value' => 1,
//   'audited' => false,
//   'reportable' => true,
//   'unified_search' => false,
//   'merge_filter' => 'disabled',
//   'pii' => false,
//   'calculated' => false,
//   'len' => 100,
//   'size' => '20',
//   'options' => 'agent_priority_list',
//   'default' => NULL,
//   'dbType' => 'varchar',
// );
$dictionary["Lead"]["fields"]["rebate_script_c"] = array(
  'labelValue' => 'Rebate Script',
  'dependency' => '',
  'required_formula' => '',
  'readonly' => '1',
  'readonly_formula' => '',
  'required' => false,
//  'source' => 'non-db',
  'name' => 'rebate_script_c',
  'vname' => 'LBL_REBATE_SCRIPT',
  'type' => 'html',
  'massupdate' => false,
  'hidemassupdate' => false,
  'no_default' => false,
  'comments' => '',
  'help' => 'Read if claiming the rebate',
  'importable' => 'false',
  'duplicate_merge' => 'disabled',
  'duplicate_merge_dom_value' => 0,
  'audited' => false,
  'reportable' => true,
  'unified_search' => false,
  'merge_filter' => 'disabled',
  'pii' => false,
  'calculated' => false,
  'default_value' => '<p><span style="font-family:arial, helvetica, sans-serif;"><em>Exact wording:</em> <strong>The information provided by you will be used to complete an application to receive the Australian Government Rebate on Private Health Insurance.</strong></span></p>
<p><span><strong>1) Can you confirm this policy is for yourself (and for your partner/family)?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Complete application process and re-quote without rebate reduction.</span></p>
<p><span>EXACT WORDING: (If No read statement): Applicants not covered by the policy cannot claim the Australian Government Rebate on Private Health Insurance (excluding child only policies) and employers and trustees of organizations cannot claim the Australian Government Rebate on Private Health Insurance on policies paid on behalf of employees.</span></p>
<p><span><strong>2)</strong> <strong>Are all people on the policy eligible for Medicare?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Persons not covered by Medicare cannot join the fund.</span></p>
<p><span>Personal details of all other persons are recorded on the new-join application.</span></p>
<div><span>If rebate process is standalone - Agent will need to obtain other persons details covered;Person One DOB&gt;</span></div>
<div> </div>
<div>
<p><span><strong>3) </strong><strong>What is your full name as its shown on your Medicare card? </strong>(Name printed on Medicare card).</span></p>
<div>
<p><span>If rebate process is standalone<strong> - </strong>Agent to confirm below;</span></p>
<p><span>-Medicare Card number and Valid to date</span></p>
<p><span>-Permanent home address and/or Postal address</span></p>
<p><span>-Date of birth</span></p>
<p><span>-Gender</span></p>
<p><span><strong><strong>4)  From what date would you like the premium reduction to commence? </strong>(This can be the start date of the policy).</strong></span></p>
<p><span><strong><span><strong>5) Do you declare that the information you have provided is complete and correct?  Do you understand that giving false or misleading information is a serious offence? </strong>(Please state clearly yes or no)</span></strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Agent to advise the application cannot be finalised without completing declaration. Agent to complete application process and re-quote without rebate reduction.</span></p>
<p><span><span> </span><span><strong>6)</strong> <strong>Privacy and your personal information:</strong></span></span></p>
<div>
<p><span><strong>The privacy and security of your personal information is important to us, and is protected by law. We need to collect this information so we can process and manage your applications and payments, and provide services to you. We only share your information with other parties where you have agreed, or where law allows or requires it. For more information, go to <a class="external-link" href="http://servicesaustralia.gov.au/privacy">servicesaustralia.gov.au/privacy</a></strong></span></p>
</div>
</div>
</div>',
      'default' => '<p><span style="font-family:arial, helvetica, sans-serif;"><em>Exact wording:</em> <strong>The information provided by you will be used to complete an application to receive the Australian Government Rebate on Private Health Insurance.</strong></span></p>
<p><span><strong>1) Can you confirm this policy is for yourself (and for your partner/family)?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Complete application process and re-quote without rebate reduction.</span></p>
<p><span>EXACT WORDING: (If No read statement): Applicants not covered by the policy cannot claim the Australian Government Rebate on Private Health Insurance (excluding child only policies) and employers and trustees of organizations cannot claim the Australian Government Rebate on Private Health Insurance on policies paid on behalf of employees.</span></p>
<p><span><strong>2)</strong> <strong>Are all people on the policy eligible for Medicare?</strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Persons not covered by Medicare cannot join the fund.</span></p>
<p><span>Personal details of all other persons are recorded on the new-join application.</span></p>
<div><span>If rebate process is standalone - Agent will need to obtain other persons details covered;Person One DOB&gt;</span></div>
<div> </div>
<div>
<p><span><strong>3) </strong><strong>What is your full name as its shown on your Medicare card? </strong>(Name printed on Medicare card).</span></p>
<div>
<p><span>If rebate process is standalone<strong> - </strong>Agent to confirm below;</span></p>
<p><span>-Medicare Card number and Valid to date</span></p>
<p><span>-Permanent home address and/or Postal address</span></p>
<p><span>-Date of birth</span></p>
<p><span>-Gender</span></p>
<p><span><strong><strong>4)  From what date would you like the premium reduction to commence? </strong>(This can be the start date of the policy).</strong></span></p>
<p><span><strong><span><strong>5) Do you declare that the information you have provided is complete and correct?  Do you understand that giving false or misleading information is a serious offence? </strong>(Please state clearly yes or no)</span></strong></span></p>
<p><span>Customer Response: Yes/No</span></p>
<p><span>Yes – Progresses to next section.</span></p>
<p><span>No – Agent to advise the application cannot be finalised without completing declaration. Agent to complete application process and re-quote without rebate reduction.</span></p>
<p><span><span> </span><span><strong>6)</strong> <strong>Privacy and your personal information:</strong></span></span></p>
<div>
<p><span><strong>The privacy and security of your personal information is important to us, and is protected by law. We need to collect this information so we can process and manage your applications and payments, and provide services to you. We only share your information with other parties where you have agreed, or where law allows or requires it. For more information, go to <a class="external-link" href="http://servicesaustralia.gov.au/privacy">servicesaustralia.gov.au/privacy</a></strong></span></p>
</div>
</div>
</div>',
  'dbType' => 'text',
);

$dictionary["Lead"]["fields"]["claiming_process_c"] = array(
    'required' => false,
    'name' => 'claiming_process_c',
    'vname' => 'LBL_CLAIMING_PROCESS',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Explain to the prospect how to lodge claims',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => false,
    'calculated' => false,
);
$dictionary["Lead"]["fields"]["oms_registration_c"] = array(
    'required' => false,
    'name' => 'oms_registration_c',
    'vname' => 'LBL_OMS_REGISTRATION',
    'type' => 'bool',
    'massupdate' => true,
    'no_default' => false,
    'help' => 'Explain how the member sets this up',
    'importable' => 'true',
    'duplicate_merge' => 'enabled',
    'duplicate_merge_dom_value' => '1',
    'audited' => true,
    'reportable' => true,
    'unified_search' => false,
    'merge_filter' => 'disabled',
    'pii' => false,
    'default' => false,
    'calculated' => false,
);
