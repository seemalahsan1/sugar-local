<?php
if (!defined('HAMBS_API_INCLUDED') || !sugarEntry) require_once('custom/include/CRMStrategy/SingleView/Connectors/HAMBS/CRMS_Hambs.php');
array_push($job_strings, 'NightlyUpdateFetchMembershipDetails');


function NightlyUpdateFetchMembershipDetails()
{
    register_shutdown_function('fatalErrorShutdownHandlerForReadNightlyUpdate');


    //Check if  the environment would be Multi Brand or Single Brand.
    require_once("custom/modules/CRM_Integration_Log/log_integration_detail.php");
    $sql = "select parameter_value  from cp_configuration_parameters where name='Multi_Brand' Limit 1";
    $result_multi_brand = $GLOBALS['db']->query($sql);
    $row_multi_brand = $result_multi_brand->fetch_assoc();
    $multi_bran_flag = $row_multi_brand['parameter_value'];

    $set_urls = array();
    if ($multi_bran_flag == 0) {
        $values     = array(
            'login_Url',
            'GetMembershipURL',
            'GetMembershipCommGrpURL',
            'GetPersonalCommGrpURL',
            'Grant_Type',
            'ClientID',
            'Client_Secret',
            'User',
            'Password',
            'MembershipGetBasic',
            'Basic',
            'PartyID',
            'PostmanToken'
        );
        $SugarQuery = new SugarQuery();
        $SugarQuery->select(array(
            'parameter_value',
            'name'
        ));
        $SugarQuery->from(BeanFactory::newBean('CP_Configuration_Parameters'));
        $SugarQuery->where()->in('name', $values);
        $result = $SugarQuery->execute();
        //                   $GLOBALS['log']->fatal("Return from Sugar Query: " . json_encode($result));

        foreach ($result as $result_one) {
            $set_urls[$result_one['name']] = $result_one['parameter_value'];
        }


        /******* End of Getting values from Configuration Module ******/
    } else {
        $sql = "select brand_c as brand,loginurl_c as login_Url, getmembershipurl_c as GetMembershipURL,getmembershipcommgrpurl_c as GetMembershipCommGrpURL ,getpersonalcommgrpurl_c as GetPersonalCommGrpURL,grant_type_c as Grant_Type, client_id_c as ClientID,client_secret_c as Client_Secret,username_c as User, password_c as Password, membershipgetbasic_c as MembershipGetBasic, basic_c as Basic,partyid_c as PartyID  from br_brand A, br_brand_cstm B where A.id=B.id_c and A.deleted=0 Limit 100";
        $result_brand = $GLOBALS['db']->query($sql);
        while ($row_brand = $result_brand->fetch_assoc()) {
            $set_urls[$row_brand['brand']] =
                array(
                    'login_Url' => $row_brand['login_Url'],
                    'GetMembershipURL' => $row_brand['GetMembershipURL'],
                    'GetMembershipCommGrpURL' => $row_brand['GetMembershipCommGrpURL'],
                    'GetPersonalCommGrpURL' => $row_brand['GetPersonalCommGrpURL'],
                    'Grant_Type' => $row_brand['Grant_Type'],
                    'ClientID' => $row_brand['ClientID'],
                    'Client_Secret' => $row_brand['Client_Secret'],
                    'User' => $row_brand['User'],
                    'Password' => $row_brand['Password'],
                    'MembershipGetBasic' => $row_brand['MembershipGetBasic'],
                    'Basic' => $row_brand['Basic'],
                    'PartyID' => $row_brand['PartyID'],
                );
        }
    }



    $sql = "SELECT * FROM mem_membership mm inner join mem_membership_cstm mmc ON mm.id  = mmc.id_c 
            WHERE mmc.nightly_process_check_c = 1 and mmc.nightly_process_status_c = 'Pending' and mm.deleted = 0 ";

    $res = $GLOBALS['db']->query($sql);

    global $db;

    global $current_user;
    $timedate = new TimeDate($current_user);
    // returns current date/time in the user's timezone

    //	$db->beginTransaction();
    $GLOBALS['log']->fatal("CRMS Debug - " . $res->num_rows);
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $id = $row['id'];
            $membership_bean = BeanFactory::retrieveBean("mem_Membership", $id);

            $batchBean = null;
            $batchSQL = "SELECT *,bb.id as batch_id FROM ba_batches_mem_membership_1_c bbm
			INNER JOIN mem_membership mm ON bbm.ba_batches_mem_membership_1mem_membership_idb = mm.id 
			INNER JOIN ba_batches bb ON bbm.ba_batches_mem_membership_1ba_batches_ida = bb.id 
			where mm.id = '" . $membership_bean->id . "' and bb.deleted = 0 and bbm.deleted = 0 order by bb.date_modified desc limit 1";


            $batchRes = $GLOBALS['db']->query($batchSQL);
            if ($batchRes->num_rows > 0) {
                $batchRow = $batchRes->fetch_assoc();
                $batchBean = BeanFactory::retrieveBean('ba_Batches', $batchRow['batch_id']);
            }



            $membership_id = $membership_bean->membership_id;

            try {

                if (!empty($membership_bean) and $membership_bean->membership_id <> '' and !empty($batchBean)) {

                    $set_url = null;
                    $set_url = array();
                    if ($multi_bran_flag == 0) {
                        $set_url = $set_urls;
                    } else {
                        $set_url = $set_urls[$membership_bean->brand_select_c];
                    }

                    $newC = new CRMS_Hambs($membership_bean->brand_select_c);
                    $membership_details = $newC->getMembership($membership_id);

                    if (empty($membership_details['membership']['membershipId'])) {
                        $api_response["status"]    = "Error";
                        $api_response["error_msg"] = json_encode($membership_details);
                        log_integration_detail("Nighty update Fetch membership", "Error", "getMembership", "Null", "Null Response", "Getting null response from HAMBS for getMembership Request", $membership_id, json_encode($membership_details),  "ba_Batches", $batchBean->id);
                        $batchBean->error_count_c =  $batchBean->error_count_c  + 1;
                        $batchBean->save();

                        $membership_bean->error_message_c = json_encode($membership_details);
                        $membership_bean->nightly_process_status_c = "Error";
                        $membership_bean->last_updated_c = $timedate->getNow(true);
                        $membership_bean->save();
                        continue;
                    }

                    if (!empty($membership_details['membership']['membershipId'])) {

                        $membership_bean->isprospectivemembership_c = $membership_details['membership']['isProspectiveMembership'];
                        $membership_bean->product_rate_code_c  = $membership_details['membership']['healthCover']['rateCode'];
                        $membership_bean->cover_status   = $membership_details['membership']['healthCover']['coverStatus'];
                        $membership_bean->effective_date = $membership_details['membership']['healthCover']['effectiveDate'];
                        $membership_bean->join_date      = $membership_details['membership']['healthCover']['joinDate'];

                        $membership_bean->due_date                    = $membership_details['membership']['contribution']['dueDate'];
                        $membership_bean->debit_on_date_c             = $membership_details['membership']['contribution']['debitOnDate'];
                        $membership_bean->paid_to_date                = $membership_details['membership']['contribution']['paidToDate'];
                        $membership_bean->membership_frequency        = $membership_details['membership']['contribution']['frequency'];
                        $membership_bean->frequencyeffectivedate_c    = $membership_details['membership']['contribution']['frequencyEffectiveDate'];
                        $membership_bean->isrebatedeclarationviewed_c = $membership_details['membership']['contribution']['isRebateDeclarationViewed'];
                        $membership_bean->rebatestatus_c              = $membership_details['membership']['contribution']['rebateStatus'];
                        $membership_bean->rebate_tier_c              = $membership_details['membership']['contribution']['rebateTier'];
                        $membership_bean->rebate_tier_effective_date_c = $membership_details['membership']['contribution']['rebateTierEffectiveDate'];
                        $membership_bean->rebatestatuseffectivedate_c = $membership_details['membership']['contribution']['rebateStatusEffectiveDate'];
                        $membership_bean->rebatepercentage_c          = $membership_details['membership']['contribution']['rebatePercentage'];


                        foreach ($membership_details['membership']['addresses'] as $address) {
                            if ($address['addressType'] == "Home") {
                                $membership_bean->home_address_street_c         = $address['line1'];
                                $membership_bean->home_address_city_c           = $address['suburb'];
                                $membership_bean->home_address_country_c        = $address['countryCode'];
                                $membership_bean->home_address_state_c          = $address['stateCode'];
                                $membership_bean->home_address_postalcode_c     = $address['postCode'];
                                $membership_bean->home_address_effective_date_c = $address['effectiveDate'];
                                $membership_bean->ishomeaddressactive_c         = $address['isActive'];
                            } else if ($address['addressType'] == "Postal") {
                                $membership_bean->postal_address_street_c       = $address['line1'];
                                $membership_bean->postal_address_city_c         = $address['suburb'];
                                $membership_bean->postal_address_country_c      = $address['countryCode'];
                                $membership_bean->postal_address_state_c        = $address['stateCode'];
                                $membership_bean->postal_address_postalcode_c   = $address['postCode'];
                                $membership_bean->post_address_effective_date_c = $address['effectiveDate'];
                                $membership_bean->ispostaladdressactive_c       = $address['isActive'];
                            }
                        }

                        /***************** Credit Account Details *****************/
                        foreach ($membership_details['membership']['creditAccounts'] as $credit_account) {
                            $membership_bean->credit_account_id_c         = $credit_account['accountId'];
                            $membership_bean->credit_account_name_c           = $credit_account['accountName'];
                            $membership_bean->credit_account_type_code_c        = $credit_account['accountTypeCode'];
                            $membership_bean->credit_isactive_c          = $credit_account['isActive'];
                            if (!empty($credit_account['bankAccount'])) {
                                $membership_bean->credit_bsbnumber_c     = $credit_account['bankAccount']['bsbNumber'];
                                $membership_bean->credit_account_number_c =  $credit_account['bankAccount']['accountNumber'];
                            }
                        }

                        /***************** Debit Account Details *****************/

                        foreach ($membership_details['membership']['debitAccounts'] as $debit_account) {
                            $membership_bean->debit_account_id_c         = $debit_account['accountId'];
                            $membership_bean->debit_account_name_c           = $debit_account['accountName'];
                            $membership_bean->debit_account_type_code_c        = $debit_account['accountTypeCode'];
                            $membership_bean->debit_isactive_c          = $debit_account['isActive'];
                            if (!empty($debit_account['bankAccount'])) {
                                $membership_bean->debit_bsbnumber_c     = $debit_account['bankAccount']['bsbNumber'];
                                $membership_bean->debit_account_number_c =  $debit_account['bankAccount']['accountNumber'];
                            }
                            if (!empty($debit_account['chargeCard'])) {
                                $membership_bean->debit_reference_number_c     = $debit_account['chargeCard']['referenceNumber'];
                            }
                        }

                        if (!empty($membership_details['membership']['eligibility'])) {
                            $membership_bean->eligibility_reason_code_c = $membership_details['membership']['eligibility']['reasonCode'];
                        }

                        foreach ($membership_details['person']['phoneNumbers'] as $phone_number) {
                            if ($phone_number['phoneNumberType'] == 'Home') {
                                $membership_bean->home_phone_c        = $phone_number['phoneNumber'];
                                $membership_bean->ishomephoneactive_c = $phone_number['isActive'];
                            } else if ($phone_number['phoneNumberType'] == 'Work1') {
                                $membership_bean->work_phone_c        = $phone_number['phoneNumber'];
                                $membership_bean->isworkphoneactive_c = $phone_number['isActive'];
                            } else if ($phone_number['phoneNumberType'] == 'Mobile1') {
                                $membership_bean->mobile_phone_c        = $phone_number['phoneNumber'];
                                $membership_bean->ismobilephoneactive_c = $phone_number['isActive'];
                            }
                        }

                        $temp_custom = "";
                        foreach ($membership_details['membership']['customProperties'] as $custom_property) {

                            $temp_custom = $temp_custom . $custom_property['propertyCode'] . " : " . $custom_property['value'] . "\n";
                            //$membership_bean->custom_key_c = $custom_property['Key'];
                            //$membership_bean->custom_value_c = $custom_property['Value'];
                            //$membership_bean->custom_token = $custom_property['ConcurrencyToken'];
                        }

                        $membership_bean->custom_property_c = $temp_custom;

                        $membership_bean->groupcodeeffectivedate_c     =   $membership_bean->groupcodeeffectivedate_c = $membership_details['membership']['group']['effectiveDate'];
                        $membership_bean->groupcode_c = $membership_details['membership']['group']['groupCode'];
                        $membership_bean->agentcode_c = $membership_details['membership']['agent']['agentCode'];
                        $membership_bean->agentcodeeffectivedate_c = $membership_details['membership']['agent']['effectiveDate'];
                        $membership_bean->branchcode_c = $membership_details['membership']['branch']['branchCode'];
                        $membership_bean->branchcodeeffectivedate_c = $membership_details['membership']['branch']['effectiveDate'];
                        $membership_bean->locationcode_c = $membership_details['membership']['site']['locationCode'];
                        $membership_bean->sitecode_c = $membership_details['membership']['site']['siteCode'];
                        $membership_bean->siteeffectivedate_c = $membership_details['membership']['site']['effectiveDate'];
                        $membership_bean->lastclaimid_c                =    $membership_bean->lastclaimid_c = $membership_details['membership']['lastClaim']['claimId'];
                        $membership_bean->lastclaimreceivedate_c = $membership_details['membership']['lastClaim']['receivedDate'];
                        $membership_bean->lastclaimstatuscode = $membership_details['membership']['lastClaim']['claimStatusCode'];
                        $membership_bean->lastclaimstatuseffectivedate = $membership_details['membership']['lastClaim']['claimStatusEffectiveDate'];
                        $membership_bean->lastcontributionreceiptid_c = $membership_details['membership']['lastContributionReceipt']['receiptId'];
                        $membership_bean->lastcontributionreceiptamt_c = $membership_details['membership']['lastContributionReceipt']['amount'];
                        $membership_bean->lastcontributionrceiveddate = $membership_details['membership']['lastContributionReceipt']['receivedDate'];
                        $membership_bean->lastcontributionprcesseddate = $membership_details['membership']['lastContributionReceipt']['processedDate'];

                        /******* Adding relation to Group Bean with Membership ********/
                        $query = " Select id_c from grp_group_cstm where group_code_c ='" . $membership_bean->groupcode_c . "'";
                        //    $GLOBALS['log']->fatal("the group query is " . $query); 
                        $resgc   = $GLOBALS['db']->query($query);
                        $rowgc   = $resgc->fetch_assoc();
                        if ($rowgc['id_c'] <> null and $rowgc['id_c'] <> '') {
                            $membership_bean->load_relationship('grp_group_mem_membership_1');
                            $membership_bean->grp_group_mem_membership_1->add($rowgc['id_c']);
                        }

                        /*******End of  Adding relation to Group Bean with Membership ********/

                        $temp_membership_details = $membership_details['membership']['membershipPersons'];

                        /***************** Getting the credit accounts **************************/

                        $memgivenname = '';
                        $memlastname = '';

                        foreach ($temp_membership_details as $member_persons) {

                            if (isset($member_persons['relationshipCode']) and $member_persons['relationshipCode'] == "Membr") {
                                $memgivenname = $member_persons['person']['givenName'];
                                $memlastname   = $member_persons['person']['surname'];
                            }

                            if (isset($member_persons['person'])) {
                                $givenname = $member_persons['person']['givenName'];
                                $surname   = $member_persons['person']['surname'];
                                $personid  = $member_persons['person']['personId'];

                                /*** Check if person already exist with same person ID then update it ***/

                                $getContactSql  = "Select * from contacts_cstm cc inner join contacts c ON cc.id_c = c.id where personid_c = '" . $personid . "' and c.deleted = 0 limit 1 ";
                                $getContactRes = $GLOBALS['db']->query($getContactSql);
                                $contact_bean = null;
                                if ($getContactRes->num_rows > 0) {
                                    $getContactRow = $getContactRes->fetch_assoc();
                                    $contact_bean = BeanFactory::retrieveBean("Contacts", $getContactRow['id']);
                                } else {
                                    $contact_bean = BeanFactory::newBean("Contacts");
                                    $contact_bean->brand_select_c = $membership_bean->brand_select_c;
                                }
                                $contact_bean->brand_select_c  = $membership_bean->brand_select_c;
                                $contact_bean->first_name  = $givenname;
                                $contact_bean->last_name = $surname;
                                $contact_bean->membership_effective_date_c =    $member_persons['effectiveDate'];
                                $contact_bean->membership_joining_date_c =    $member_persons['joinDate'];
                                $contact_bean->relationship_code_c =    trim($member_persons['relationshipCode']);
                                $contact_bean->membership_person_status_c =    $member_persons['membershipPersonStatus'];
                                $contact_bean->membershippersonstatusreason_c =    trim($member_persons['membershipPersonStatusReasonCode']);
                                $contact_bean->lhcisentryageexempt_c =    $member_persons['lhcIsEntryAgeExempt'];
                                $contact_bean->lhcisoverride_c =    $member_persons['lhcIsOverride'];
                                $contact_bean->lhcprevioushealthfundpaidhos_c =    $member_persons['lhcPreviousHealthFundPaidHospitalDays'];
                                $contact_bean->previous_healthfund_rate_cod_c = $member_persons['previousHealthFundRateCode'];
                                $contact_bean->previous_healthfund_join_dat_c = $member_persons['previousHealthFundJoinDate'];
                                $contact_bean->previous_healthfund_c = $member_persons['previousHealthFundCode'];
                                $contact_bean->previous_healthfund_mem_id_c   = $member_persons['previousHealthFundMembershipId'];
                                $contact_bean->endstudentdate_c =    $member_persons['endStudentDate'];
                                $contact_bean->endchilddate_c =    $member_persons['endChildDate'];
                                $contact_bean->isrebateapplicant_c =    $member_persons['isRebateApplicant'];
                                $contact_bean->ischilddependant =    $member_persons['isChildDependant'];
                                $contact_bean->personid_c =    $member_persons['person']['personId'];
                                $contact_bean->personeffectivedate_c =    $member_persons['person']['effectiveDate'];
                                $contact_bean->middlename_c =    $member_persons['person']['middleName'];
                                $contact_bean->gender_c =    $member_persons['person']['gender'];
                                $contact_bean->birthdate =    $member_persons['person']['birthDate'];
                                $contact_bean->medicarecardnumber_c =    $member_persons['person']['medicareCardNumber'];
                                $contact_bean->medicarecard_ref_number_c  = $member_persons['person']['medicareCardReferenceNumber'];
                                $contact_bean->medicare_expiry_month_c  = $member_persons['person']['medicareCardExpiryMonth'];
                                $contact_bean->medicarecard_expiry_year_c  = $member_persons['person']['medicareCardExpiryYear'];
                                $contact_bean->medicarecard_given_name_c  = $member_persons['person']['medicareCardGivenName'];
                                $contact_bean->medicarecard_middle_name_c  = $member_persons['person']['medicareCardMiddleName'];
                                $contact_bean->medicarecard_surname_c  = $member_persons['person']['medicareCardSurname'];

                                if (isset($member_persons['person']['emailAddresses'])) {
                                    foreach ($member_persons['person']['emailAddresses'] as $emailaddress) {
                                        if ($emailaddress['emailAddressType'] == 'Personal') {
                                            $contact_bean->ispersonalemailactive_c = $emailaddress['isActive'];
                                            $contact_bean->ispersonalemailconsent_c = $emailaddress['isConsentToEmail'];
                                            $contact_bean->personalemailpreferredformat_c = $emailaddress['preferredFormat'];
                                            $contact_bean->personal_email_c = $emailaddress['emailAddress'];
                                            $contact_bean->email1               = $emailaddress['emailAddress'];
                                        }
                                    }
                                }

                                if (isset($member_persons['person']['phoneNumbers'])) {
                                    foreach ($member_persons['person']['phoneNumbers'] as $phonenumber) {
                                        if ($phonenumber['phoneNumberType'] == 'Home') {
                                            $contact_bean->phone_home = $phonenumber['phoneNumber'];
                                            $contact_bean->isphonehomeactive_c = $phonenumber['isActive'];
                                        } else if ($phonenumber['phoneNumberType'] == 'Work1') {
                                            $contact_bean->phone_work = $phonenumber['phoneNumber'];
                                            $contact_bean->isphoneworkactive_c = $phonenumber['isActive'];
                                        } else if ($phonenumber['phoneNumberType'] == 'Mobile1') {
                                            $contact_bean->phone_mobile = $phonenumber['phoneNumber'];
                                            $contact_bean->ismobileactive_c = $phonenumber['isActive'];
                                        }
                                    }
                                }

                                if (isset($member_persons['membershipCards'])) {
                                    foreach ($member_persons['membershipCards'] as $membershipcard) {
                                        $GLOBALS['log']->fatal("in membershipcard loop" . json_encode($membershipcard));
                                        $GLOBALS['log']->fatal("in membershipcard  loop try 1 " . $membershipcard['cardNumber']);

                                        $contact_bean->card_number_c = $membershipcard['cardNumber'];
                                        $contact_bean->expiry_month_c = $membershipcard['expiryMonth'];
                                        $contact_bean->expiry_year_c = $membershipcard['expiryYear'];
                                        $contact_bean->issue_date_c = $membershipcard['issueDate'];
                                        $contact_bean->issue_number_c = $membershipcard['issueNumber'];
                                        $contact_bean->card_status_c = $membershipcard['cardStatus'];
                                        $contact_bean->cardstatuseffectivedate_c = $membershipcard['cardStatusEffectiveDate'];
                                    }
                                }

                                $contact_bean->save();

                                if ($membership_bean->load_relationship('mem_membership_contacts')) {
                                    $membership_bean->mem_membership_contacts->add($contact_bean->id);
                                }
                            }
                        }


                        $fetchMembershipIdRangeCodeSql = "Select parameter_value from cp_configuration_parameters where name = 'MembershipIDRangeCode' and deleted = 0 limit 1";
                        $fetchMembershipIdRangeCodeRes = $GLOBALS['db']->query($fetchMembershipIdRangeCodeSql);
                        $fetchMembershipIdRangeCodeRow = $fetchMembershipIdRangeCodeRes->fetch_assoc();

                        if ($membership_bean->rebatestatus_c   == "Registered") {
                            $membership_bean->flg_trigger_rebate_c = true;
                        }
                        $date = new DateTime();

                        $membership_bean->membership_id_range_code = $fetchMembershipIdRangeCodeRow['parameter_value'];

                        $membership_bean->nightly_process_status_c = "Processed";
                        $membership_bean->last_updated_c =  $date->format('d/m/Y H:i');
                        $membership_bean->nightly_process_check_c = false;
                        $membership_bean->save();

                        $fullname = $membership_bean->membership_id . "-" . $memgivenname . " " . $memlastname;
                        $updateMem = "update mem_membership set name = '" . $fullname . "' where id  = '" . $membership_bean->id . "'";
                        $updateRes = $GLOBALS['db']->query($updateMem);

                        $batchBean->success_count_c = $batchBean->success_count_c + 1;
                        $batchBean->save();


                        $response['status']        = 'OK';
                        $response['membership_id'] = $membership_details['membership']['membershipId'];
                    } else {

                        $date = new DateTime();

                        $membership_bean->error_message_c = "Error, Cannot process Membership id" . $membership_id;
                        $membership_bean->nightly_process_status_c = "Error";
                        $membership_bean->last_updated_c = $date->format('d/m/Y H:i');
                        $membership_bean->save();

                        //$batchBean->description = "CUpdateFetchMembershipDetails scheduler job" . $e->getMessage();
                        $batchBean->error_count_c = $batchBean->error_count_c + 1;

                        $batchBean->save();

                        $GLOBALS['log']->fatal("Scheduled Job NightlyUpdateFetchMembershipDetails: Error, Cannot process Membership id" . $membership_id);
                        $response['status']   = 'Error';
                        $response['err_msg']  = "Error, Cannot process Membership id" . $membership_id;
                        $response['err_code'] = "Error, Cannot process Membership id" . $membership_id;
                    }
                } else {
                    if (!empty($membership_bean)) {
                        $membership_bean->error_message_c = "There is no membership bean for Membership id" . $membership_id;
                        $membership_bean->nightly_process_status_c = "Error";
                        $membership_bean->last_updated_c = $timedate->getNow(true);
                        $membership_bean->save();
                    }
                    if (!empty($batchBean)) {

                        $batchBean->error_count_c = $batchBean->error_count_c + 1;
                        $batchBean->save();
                    }

                    $GLOBALS['log']->fatal("CRMS error msg. Scheduled Job NightlyUpdateFetchMembershipDetails: There is no membership bean for Membership id" . $membership_id);
                    $response['status']  = 'Error';
                    $response['err_msg'] = "There is no membership bean for Membership id" . $membership_id;
                }
            } catch (Exception $e) {

                $batchBean->description = "Caught Exception in NightlyUpdateFetchMembershipDetails scheduler job" . $e->getMessage() . " while processing member id: " . $membership_id;
                $batchBean->save();
                $response['status']  = 'Error';
                $response['err_msg'] = "Caught Exception in NightlyUpdateFetchMembershipDetails scheduler job" . $e->getMessage() . " while processing member id: " . $membership_id;
                $GLOBALS['log']->fatal("Exception in scheduled job 'NightlyUpdateFetchMembershipDetails '" . $response['err_msg'] . "'.");
            }

            $GLOBALS['log']->fatal("CRMS log msg. Scheduled Job NightlyUpdateFetchMembershipDetails: Finished Updating Member - " . $membership_bean->name);
        } //while

    } //if for multi brand check

    return true;
}
function fatalErrorShutdownHandlerForReadNightlyUpdate()
{
    $last_error = error_get_last();
    if ($last_error['type'] === E_ERROR) {
        // fatal error
        $GLOBALS['log']->fatal("Nightly update fetch membership details job threw an exception: " . $last_error['message'] . " File: " . $last_error['file'] . " Line: " . $last_error['line']);
        log_integration_detail("Nighty update Fetch membership", "Error", "Fetch Membership details", "Null", "Null Response", "Getting null response from HAMBS for getMembership Request", "", "",  "ba_Batches", $batchBean->id);

        //	update_custom_logging($result,trim($outcome),$process_count,$unsuccessful_count,$warning_count,$custom_logging_id,$journal); 	
    }
}
