<?php

class createLeadFromEmail {

    public function createLeadFromEmailFunc($bean, $event, $arguments) {
        global $db;
        //Case 38264 Automation for Lead Creation from Emails to Join@DHF - Start
        if (strpos($bean->name, 'Triage Lead:') !== false) {
            $html = $bean->description_html;
            $dom = new DOMDocument();
            $dom->loadHTML($html);
            $elements = $dom->getElementsByTagName('*');
            for ($i = $elements->length - 1; $i >= 0; $i--) {
                $element = $elements->item($i);
                if ($element->tagName !== 'div') {
                    $newNode = $dom->createTextNode(preg_replace('/\s+/', ' ', $element->textContent));
                    $element->parentNode->replaceChild($newNode, $element);
                }
            }
            $cleanedHtml = $dom->saveHTML();
            $text = $cleanedHtml;
            $text = preg_replace('/Event Name \(if appl\.\).*?(?=Avant Form Submitter \(If appl\.\)|$)/s', '', $text);
            $text = preg_replace('/(Help Requested).*?$/m', '', $text);

            $keys = ['File Number', 'Prospect Name', 'Prospect E-mail', 'Prospect Mobile', 'Avant Form Submitter (If appl.)'];
            $result = [];
            $pattern = '/(?:' . implode('|', array_map('preg_quote', $keys)) . ')\s*(.*?)(?=' . implode('|', array_map('preg_quote', $keys)) . '|$)/i';
            preg_match_all($pattern, $text, $matches);

            foreach ($keys as $index => $key) {
                if (!empty($matches[1][$index])) {
                    // Remove any unnecessary parts from the value
                    $value = str_replace('(Click here to access lead)', '', $matches[1][$index]);
                    $result[$key] = trim(preg_replace('/\s+/', ' ', $value)); // Remove extra spaces
                }
            }
            if (!empty($result['Prospect E-mail'])) {
                $query = "SELECT rel.bean_id as bean_id FROM email_addresses emadd INNER JOIN email_addr_bean_rel rel ON emadd.id = rel.email_address_id AND emadd.email_address LIKE '%" . $result['Prospect E-mail'] . "%' and rel.bean_module = 'Leads' AND rel.deleted = 0 AND emadd.deleted = 0";
                $lead_id = $GLOBALS['db']->getOne($query);
            }
            $lead_existing_statuses = ['Dead', 'Not interested', 'Do not contact', 'Not eligible'];
            $lead_ignore_statuses = ['New', 'Follow-up', 'Assigned', 'Opportunity', 'Existing member', 'Save for later', 'Merged'];
            if (!empty($lead_id)) {
                $lead_bean = BeanFactory::retrieveBean("Leads", $lead_id);
                if (!empty($lead_bean) && in_array($lead_bean->status, $lead_existing_statuses)) {
                    $lead_bean->status = 'Recycled';
                    $lead_bean->lead_source = 'Conference';
                    $phone = $result['Prospect Mobile'];
                    $phone = preg_replace('/[^\d]/', '', $phone); // Remove non-digits
                    $lead_bean->phone_mobile = $phone;
                    $lead_bean->bdm_name_c = $result['Avant Form Submitter (If appl.)'];
                    $name = $result['Prospect Name'];
                    $nameParts = explode(' ', $name);
                    $numParts = count($nameParts);
                    if ($numParts == 2) {
                        $lead_bean->first_name = $nameParts[0];
                        $lead_bean->last_name = $nameParts[1];
                    } elseif ($numParts == 3) {
                        $lead_bean->salutation = $nameParts[0];
                        $lead_bean->first_name = $nameParts[1];
                        $lead_bean->last_name = $nameParts[2];
                    } elseif ($numParts >= 4) {
                        $lead_bean->salutation = $nameParts[0];
                        $lead_bean->first_name = $nameParts[1];
                        $lead_bean->middle_name_c = $nameParts[2];
                        $lead_bean->last_name = $nameParts[$numParts - 1]; // Last part is always the last name
                    }
                    $lead_bean->email1 = $result['Prospect E-mail'];
                    $lead_bean->save();
                } elseif (!empty($lead_bean) && in_array($lead_bean->status, $lead_ignore_statuses)) {
                    //do nothing Our sales agent will assess the email and take necessary action
                }
            } else {
                $lead_bean = BeanFactory::newBean("Leads");
                $lead_bean->status = 'New';
                $lead_bean->lead_source = 'Conference';
                $phone = $result['Prospect Mobile'];
                $phone = preg_replace('/[^\d]/', '', $phone); // Remove non-digits
                $lead_bean->phone_mobile = $phone;
                $lead_bean->bdm_name_c = $result['Avant Form Submitter (If appl.)'];
                $name = $result['Prospect Name'];
                $nameParts = explode(' ', $name);
                $numParts = count($nameParts);
                if ($numParts == 2) {
                    $lead_bean->first_name = $nameParts[0];
                    $lead_bean->last_name = $nameParts[1];
                } elseif ($numParts == 3) {
                    $lead_bean->salutation = $nameParts[0];
                    $lead_bean->first_name = $nameParts[1];
                    $lead_bean->last_name = $nameParts[2];
                } elseif ($numParts >= 4) {
                    $lead_bean->salutation = $nameParts[0];
                    $lead_bean->first_name = $nameParts[1];
                    $lead_bean->middle_name_c = $nameParts[2];
                    $lead_bean->last_name = $nameParts[$numParts - 1]; // Last part is always the last name
                }
                $lead_bean->email1 = $result['Prospect E-mail'];
                $lead_bean->save();
            }
            return;
        }
        //Case 38264 Automation for Lead Creation from Emails to Join@DHF - END
        $inbound_mailbox_name='';
        $mailbox_name='';
        $inbound_mailbox_name = $db->getOne("select parameter_value from cp_configuration_parameters where name= 'Life Lead Inbound' ");
        if (!empty($bean->mailbox_id)) {
            $mailbox_name = $db->getOne("Select name from inbound_email where id = '". $bean->mailbox_id ."' and deleted = 0 ");
        }
        if ($arguments['isUpdate'] !== 1 && $bean->type == 'inbound' && !empty($mailbox_name) && !empty($inbound_mailbox_name) && strtolower($mailbox_name) == strtolower($inbound_mailbox_name)) {
            $htmlContent = $bean->description_html;
            $htmlContent = preg_replace('/<h3>/', '<br /><h3>', $htmlContent);
            $htmlContent = preg_replace('/<h4>/', '<br /><h4>', $htmlContent);
            $htmlContent = preg_replace('/<\/h3>/', '</h3><br />', $htmlContent);
            $htmlContent = preg_replace('/<\/h4>/', '</h4><br />', $htmlContent);
            $explodedArray = explode('<br />', $htmlContent);

            $currentSection = '';
            $dataArray = [];

            foreach ($explodedArray as $value) {
                $strippedValue = strip_tags($value);
                if (strpos($strippedValue, '<h') !== false) {
                    preg_match('/<h\d+>(.*?)<\/h\d+>/', $strippedValue, $matches);
                    if ($matches) {
                        $currentSection = trim($matches[1]);
                        $dataArray[$currentSection][] = $currentSection;
                    }
                } else {
                    $dataArray[$currentSection][] = $strippedValue;
                }

            }

            foreach ($dataArray as $section => $values) {
                $keyValuePairs = [];
                foreach ($values as $value) {
                    if (strpos($value, ':') !== false) {
                        // Split the value into key and value
                        list($key, $value) = explode(':', $value, 2);
                        $key = trim($key);
                        $value = trim($value, chr(0xC2).chr(0xA0));
                        if (!array_key_exists($key, $keyValuePairs)) {
                            $keyValuePairs[$key] = $value;
                        }
                    }
                }
            }
            $count = 0;
            if (!empty($keyValuePairs['Email'])) {
                $query = "SELECT COUNT(*) as email_count FROM email_addresses emadd INNER JOIN email_addr_bean_rel rel ON emadd.id = rel.email_address_id AND emadd.email_address LIKE '%" . $keyValuePairs['Email'] . "%' and rel.bean_module = 'Users' AND rel.deleted = 0 AND emadd.deleted = 0";
                $count = $GLOBALS['db']->getOne($query);
            }
            if ($count > 0) {
                return;
            }

            //check if lifelead exist
            $life_lead_id = '';
            $parent_type = 'LL_Life_Lead';
            $existing_lead_data = $this->findExistingLifeLead(trim($keyValuePairs['Email']));
            $GLOBALS['log']->fatal($keyValuePairs, $keyValuePairs['Email']  , $existing_lead_data);
            if (empty($existing_lead_data['id'])) {
                //If no lead found then create a new life lead, linked opp, linked life contact
                $leadBean = $this->createLifeLead($keyValuePairs, $htmlContent);
                $life_lead_id = $leadBean->id;
            } else if (!empty($existing_lead_data['id']) && $existing_lead_data['module'] == 'LL_Life_Lead') {
                //If lead is found with in consent days then link this email to existing life lead or opp if lead is converted
                $life_lead_id = $existing_lead_data['id'];
                $opp_id = $this->findExistingLifeContact($life_lead_id);
                if (!empty($opp_id)) {
                    $life_lead_id =  $opp_id;
                    $parent_type = 'Opportunities';
                }
            } 
            //Linking Email to Life Lead
            if (!empty($life_lead_id)) {
                $bean->parent_id = $life_lead_id;
                $bean->parent_type = $parent_type;
            }
        }
    }

    public function createLifeLead($keyValuePairs,$htmlContent){
        $lifeLeads = BeanFactory::newBean('LL_Life_Lead');
        $lifeLeads->salutation = $keyValuePairs['Salutation'];
        if (empty($keyValuePairs['Surname'])) {
            $names = explode(' ', trim($keyValuePairs['Name']));
            $lifeLeads->first_name = isset($names[0]) ? trim($names[0]) : '';
            $lifeLeads->last_name = isset($names[1]) ? trim($names[1]) : '';
        } else {
            $lifeLeads->first_name = $keyValuePairs['Name'];
            $lifeLeads->last_name = $keyValuePairs['Surname'];
        }
        $lifeLeads->email1 = trim($keyValuePairs['Email']);
        //checking if required fields are empty then do not create lead.
        if (empty($lifeLeads->email1) || empty($lifeLeads->last_name)) {
            return;
        }
        $lifeLeads->phone_mobile = $keyValuePairs['Phone'];
        $lifeLeads->gender_c = $keyValuePairs['Gender'];
        $lifeLeads->occupation_c = $keyValuePairs['Occupation'];
        $lifeLeads->primary_address_postalcode = $keyValuePairs['Post Code'];
        $lifeLeads->primary_address_state = $keyValuePairs['State'];
        if (!empty($keyValuePairs['Date of birth'])) {
            $dateTime = DateTime::createFromFormat('d-m-Y', $keyValuePairs['Date of birth']);
            if ($dateTime) {
                $formattedDate = $dateTime->format('d/m/Y');
                $lifeLeads->birthdate = $formattedDate;
            }
        }
        $htmlContent = strip_tags($htmlContent, '<br><h3><h4>');

        $sections = preg_split('/<(h[34])[^>]*>/i', $htmlContent, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);

        $resultArray = [];

        foreach ($sections as $section) {
            $explodedArray = explode('<br />', $section);
            $keyValuePairs = [];
            foreach ($explodedArray as $value) {
                $value = strip_tags($value);
                if (strpos($value, ':') !== false) {
                    list($key, $value) = explode(':', $value, 2);
                    $key = trim($key);
                    $value = trim($value, chr(0xC2).chr(0xA0));
                    $keyValuePairs[$key] = $value;
                }
            }
            if (isset($explodedArray[0])) {
                $resultArray[trim(strip_tags($explodedArray[0]))] = $keyValuePairs;
            }
        }

        $lifeLeads->income_protection_sum_insure_c = $resultArray['Income Protection Cover']['Cover'];

        //LIFE COVER
        $lifeLeads->life_cover_sum_insured_c = $resultArray['Life Cover']['Cover'];
        $lifeLeads->life_cover_ownership_c = $resultArray['Life Cover']['Ownership'];
        $lifeLeads->life_cover_pay_by_rollover_c = $resultArray['Life Cover']['Pay by Rollover'];
        $lifeLeads->life_cover_structure_c = $resultArray['Life Cover']['Structure'];
        $lifeLeads->life_cover_premium_waiver_c = $resultArray['Life Cover']['Premium Waiver'];

        //Total and Permanent Disability Cover
        $lifeLeads->tpd_sum_insured_c = $resultArray['Total and Permanent Disability Cover']['Cover'];
        $lifeLeads->tpd_ownership_c = $resultArray['Total and Permanent Disability Cover']['Ownership'];
        $lifeLeads->tpd_pay_by_rollover_c = $resultArray['Total and Permanent Disability Cover']['Pay by Roll-over'];
        $lifeLeads->tpd_structure_c = $resultArray['Total and Permanent Disability Cover']['Structure'];
        $lifeLeads->tpd_occupation_type_c = $resultArray['Total and Permanent Disability Cover']['Occupation'];
        $lifeLeads->tpd_premium_waiver_c = $resultArray['Total and Permanent Disability Cover']['Premium Waiver'];

        //Trauma Cover
        $lifeLeads->trauma_sum_insured_c = $resultArray['Trauma Cover']['Cover'];
        $lifeLeads->trauma_structure_c = $resultArray['Trauma Cover']['Structure'];
        $lifeLeads->trauma_reinstatement_c = $resultArray['Trauma Cover']['Reinstatement'];
        $lifeLeads->trauma_ownership_c = $resultArray['Trauma Cover']['Ownership'];

        //Income Protection Cover
        $lifeLeads->income_protection_sum_insure_c = $resultArray['Income Protection Cover']['Cover'];
        $lifeLeads->ip_monthly_cover_c = $resultArray['Income Protection Cover']['Monthly Cover'];
        $lifeLeads->income_protection_ownership_c = $resultArray['Income Protection Cover']['Ownership'];
        $lifeLeads->ip_pay_by_rollover_c = $resultArray['Income Protection Cover']['Pay by Roll-over'];
        $lifeLeads->ip_increase_claim_benefit_c = $resultArray['Income Protection Cover']['Increase Claim Benefit'];
        $lifeLeads->ip_waiting_period_c = $resultArray['Income Protection Cover']['Waiting Period'];
        $lifeLeads->ip_benefit_period_c = $resultArray['Income Protection Cover']['Benefit Period'];
        $lifeLeads->ip_priority_c = $resultArray['Income Protection Cover']['Priority'];
        $lifeLeads->ip_accident_benefit_c = $resultArray['Income Protection Cover']['Accident Benefit'];
        $lifeLeads->ip_structure_c = $resultArray['Income Protection Cover']['Structure'];
        
        $lifeLeads->lead_group_c = 'Website';
        $lifeLeads->lead_source_c = 'Omnium Lead';
        $this->assignUserToLead($lifeLeads);
        $lifeLeads->save();
        $GLOBALS['log']->fatal('full lifelead');
        return $lifeLeads;
    }
    public function findExistingLifeLead($email)
    {
        $response = array('module' => '', 'id' => '');
        if (!empty($email)) {
            $query = "SELECT 
                        ll_life_lead_cstm.consent_days_left_c as 'consent_days',
                        ll_life_lead_cstm.id_c as 'lead_id'
                    FROM
                        email_addresses emadd
                            INNER JOIN
                        email_addr_bean_rel rel ON emadd.id = rel.email_address_id
                            INNER JOIN
                        ll_life_lead_cstm ON ll_life_lead_cstm.id_c = rel.bean_id
                            INNER JOIN
                        ll_life_lead ON ll_life_lead.id = ll_life_lead_cstm.id_c
                            AND ll_life_lead.deleted = 0
                            AND emadd.email_address LIKE '%" . $email . "%'
                            AND rel.bean_module = 'LL_Life_Lead'
                            AND rel.deleted = 0
                            AND emadd.deleted = 0
                            ORDER BY consent_days_left_c DESC ";
            $check_lead_query = $GLOBALS['db']->query($query);
            $row_cnt = mysqli_num_rows($check_lead_query);
            $row_lead = $GLOBALS['db']->fetchByAssoc($check_lead_query);
            if ($row_cnt > 0) {
                $ll_lead_id = $row_lead['lead_id'];
                $consent_days = $row_lead['consent_days'];
                $GLOBALS['log']->fatal('row_lead', $row_lead);
                if ($consent_days > 0) {
                    $response =  array('module' => 'LL_Life_Lead', 'id' => $ll_lead_id);
                } 
            }
        }
        return $response;
    }
    public function findExistingLifeContact($ll_id)
    {
        $query = "SELECT 
                        opportunities.id as 'life_opp_id'
                    FROM
                        ll_life_lead
                            INNER JOIN
                        ll_life_lead_cstm ON ll_life_lead.id = ll_life_lead_cstm.id_c
                            INNER JOIN
                        opportunities_ll_life_lead_1_c ON ll_life_lead_cstm.id_c = opportunities_ll_life_lead_1_c.opportunities_ll_life_lead_1ll_life_lead_idb
                            AND opportunities_ll_life_lead_1_c.deleted = 0
                            INNER JOIN
                        opportunities ON opportunities.id = opportunities_ll_life_lead_1_c.opportunities_ll_life_lead_1opportunities_ida
                            AND opportunities.deleted = 0
                            INNER JOIN
                        opportunities_life_contacts_1_c ON opportunities_life_contacts_1_c.opportunities_life_contacts_1opportunities_ida = opportunities.id
                            AND opportunities_life_contacts_1_c.deleted = 0
                            INNER JOIN
                        life_contacts ON life_contacts.id = opportunities_life_contacts_1_c.opportunities_life_contacts_1life_contacts_idb
                            AND life_contacts.deleted = 0
                    WHERE
                        ll_life_lead.deleted = 0
                            AND ll_life_lead.id = '" . $ll_id . "' ";
        $check_contact_query = $GLOBALS['db']->query($query);
        $row_cnt = mysqli_num_rows($check_contact_query);
        $GLOBALS['log']->fatal('else consent',        $check_contact_query );
        $row_contact = $GLOBALS['db']->fetchByAssoc($check_contact_query);
        if ($row_cnt > 0) {
            return $row_contact['life_opp_id'];
        } else {
            return '';
        }
    }
    public function assignUserToLead($lifeLeads)
    {
        $availableUsers = $this->getAvailableUsers();
        $lastAssignedUserId = $this->getLastUserDFSAssigned();
        $usersArray = array_values($availableUsers);
        $currentIndex = array_search($lastAssignedUserId, $usersArray);
        if ($currentIndex === false) {
            $nextIndex = 0;
        } else {
            $nextIndex = ($currentIndex + 1) % count($usersArray);
        }
        $lifeLeads->assigned_user_id = $usersArray[$nextIndex];
        $lifeLeads->last_user_assigned = $usersArray[$nextIndex];
    }

    public function getLastUserDFSAssigned() {
        $sql = "SELECT assigned_user_id FROM ll_life_lead WHERE last_user_assigned != '' AND deleted = 0 ORDER BY date_entered DESC LIMIT 1";
        $user_number = $GLOBALS['db']->getOne($sql);
        return $user_number;
    }

    public function getAvailableUsers()
    {
        // Fetching DFS Managers
        $sql = "SELECT users.id AS user_id 
                FROM users 
                INNER JOIN team_memberships ON team_memberships.user_id = users.id 
                INNER JOIN teams ON teams.id = team_memberships.team_id 
                WHERE teams.name = 'DFS Management' AND users.deleted = 0 AND team_memberships.deleted = 0";
        $result = $GLOBALS['db']->query($sql);
        $dfs_managers = [];

        while ($row = $GLOBALS['db']->fetchByAssoc($result)) {
            $dfs_managers[] = $row['user_id'];
        }

        // Fetching DFS Users
        $query = "SELECT users.id AS user_id 
                FROM users 
                INNER JOIN team_memberships ON team_memberships.user_id = users.id 
                INNER JOIN teams ON teams.id = team_memberships.team_id 
                WHERE teams.name = 'DFS_Assign_Lead' AND users.deleted = 0 AND team_memberships.deleted = 0";
        $result = $GLOBALS['db']->query($query);
        $dfs_users = [];

        while ($row = $GLOBALS['db']->fetchByAssoc($result)) {
            $dfs_users[] = $row['user_id'];
        }
        $users_excluding_managers = array_diff($dfs_users, $dfs_managers);
        $users_excluding_managers = array_values($users_excluding_managers);
        return $users_excluding_managers;
    }

}

