<?php


class convertAvLeadApi extends ModuleApi {
    public function registerApiRest()
    {
        return array(
            'convertAvLead' =>  array(
                'reqType' => 'GET',
                'path' => array('convertAvLead'),
                'pathVars' => array('endpoint'),
                'method' => 'convertAvLead',
                'shortHelp' => '',
                'longHelp' => '',
            ),
        );
    }

    public function convertAvLead($api, $args) {
        if($args['av_lead_id'] != '') {
            $leadBean = BeanFactory::retrieveBean('LL_Life_Lead', $args['av_lead_id']);
            $leadBean->status_c = 'ConvertedToMembership';
            $leadBean->sales_process_c = 'Converted to Opp';
            $opportunitiesBean = BeanFactory::newBean('Opportunities');
            $opportunitiesBean->name = $leadBean->first_name . ' ' .  $leadBean->last_name;
            //Life Cover
            $opportunitiesBean->life_cover_sum_insured_c = $leadBean->life_cover_sum_insured_c;
            $opportunitiesBean->life_cover_premium_c = $leadBean->life_cover_premium_c;
            $opportunitiesBean->life_cover_ownership_c = $leadBean->life_cover_ownership_c;
            $opportunitiesBean->life_cover_pay_by_rollover_c = $leadBean->life_cover_pay_by_rollover_c;
            $opportunitiesBean->life_cover_structure_c = $leadBean->life_cover_structure_c;
            $opportunitiesBean->life_cover_premium_waiver_c = $leadBean->life_cover_premium_waiver_c;
            
            //TPD
            $opportunitiesBean->tpd_sum_insured_c = $leadBean->tpd_sum_insured_c;
            $opportunitiesBean->tpd_premium_c = $leadBean->tpd_premium_c;
            $opportunitiesBean->tpd_ownership_c = $leadBean->tpd_ownership_c;
            $opportunitiesBean->tpd_pay_by_rollover_c = $leadBean->tpd_pay_by_rollover_c;
            $opportunitiesBean->tpd_structure_c = $leadBean->tpd_structure_c;
            $opportunitiesBean->tpd_occupation_type_c = $leadBean->tpd_occupation_type_c;
            $opportunitiesBean->tpd_premium_waiver_c = $leadBean->tpd_premium_waiver_c;

            //Trauma
            $opportunitiesBean->trauma_sum_insured_c = $leadBean->trauma_sum_insured_c;
            $opportunitiesBean->trauma_premium_c = $leadBean->trauma_premium_c;
            $opportunitiesBean->trauma_structure_c = $leadBean->trauma_structure_c;
            $opportunitiesBean->trauma_reinstatement_c = $leadBean->trauma_reinstatement_c;
            $opportunitiesBean->trauma_ownership_c = $leadBean->trauma_ownership_c;

            //Income Protection
            $opportunitiesBean->income_protection_sum_insure_c = $leadBean->income_protection_sum_insure_c;
            $opportunitiesBean->income_protection_premium_c = $leadBean->income_protection_premium_c;
            $opportunitiesBean->ip_monthly_cover_c = $leadBean->ip_monthly_cover_c;
            $opportunitiesBean->income_protection_ownership__c = $leadBean->income_protection_ownership_c;
            $opportunitiesBean->ip_structure_c = $leadBean->ip_structure_c;
            $opportunitiesBean->ip_accident_benefit_c = $leadBean->ip_accident_benefit_c;
            $opportunitiesBean->ip_increase_claim_benefit_c = $leadBean->ip_increase_claim_benefit_c;
            $opportunitiesBean->ip_waiting_period_c = $leadBean->ip_waiting_period_c;
            $opportunitiesBean->ip_benefit_period_c = $leadBean->ip_benefit_period_c;
            $opportunitiesBean->ip_pay_by_rollover_c = $leadBean->ip_pay_by_rollover_c;
            $opportunitiesBean->ip_priority_c = $leadBean->ip_priority_c;
            $opportunitiesBean->sales_process_c = 'Insurer Quote';
            $opportunitiesBean->assigned_user_id = $leadBean->assigned_user_id;
            $opportunitiesBean->lead_source = $leadBean->lead_source_c;

            //Update opportunity_number
            $opportunitiesBean->opportunity_number = $leadBean->life_lead_number;
            $opportunitiesBean->save();

            if($opportunitiesBean->load_relationship('lcam_life_campaign_opportunities_1')){
                $opportunitiesBean->lcam_life_campaign_opportunities_1->add($leadBean->lcam_life_campaign_ll_life_lead_1lcam_life_campaign_ida);
            }
            $opportunitiesBean->save();

            $contactsBean = BeanFactory::newBean('Life_Contacts');
            $contactsBean->salutation = $leadBean->salutation;
            $contactsBean->first_name = $leadBean->first_name;
            $contactsBean->last_name = $leadBean->last_name;
            $contactsBean->phone_mobile = $leadBean->phone_mobile;
            $contactsBean->email1 = $leadBean->email1;
            $contactsBean->opportunities_life_contacts_1opportunities_ida = $opportunitiesBean->id;
            $contactsBean->assigned_user_id = $leadBean->assigned_user_id;
            $contactsBean->save();

            $leadBean->opportunities_ll_life_lead_1opportunities_ida = $opportunitiesBean->id;
            $leadBean->opportunities_ll_life_lead_1_name = $opportunitiesBean->name;
            $leadBean->save();

            //Copy Subpanel Calls Data from Life Lead to Opportunity Created
            if($leadBean->load_relationship('ll_life_lead_activities_1_calls')) {
                foreach ($leadBean->ll_life_lead_activities_1_calls->getBeans() as $callBean) {
                    $newCallBean = BeanFactory::newBean('Calls');
                    $newCallBean->name = $callBean->name;
                    $newCallBean->date_entered = $callBean->date_entered;
                    $newCallBean->date_modified = $callBean->date_modified;
                    $newCallBean->modified_user_id = $callBean->modified_user_id;
                    $newCallBean->modified_by_name = $callBean->modified_by_name;
                    $newCallBean->created_by = $callBean->created_by;
                    $newCallBean->created_by_name = $callBean->created_by_name;
                    $newCallBean->description = $callBean->description;
                    $newCallBean->duration_hours = $callBean->duration_hours;
                    $newCallBean->internal_notes = $callBean->internal_notes;
                    $newCallBean->duration_minutes = $callBean->duration_minutes;
                    $newCallBean->date_start = $callBean->date_start;
                    $newCallBean->date_end = $callBean->date_end;
                    $newCallBean->status = $callBean->status;
                    $newCallBean->direction = $callBean->direction;
                    $newCallBean->reminder_checked = $callBean->reminder_checked;
                    $newCallBean->reminder_time = $callBean->reminder_time;
                    $newCallBean->email_reminder_checked = $callBean->email_reminder_checked;
                    $newCallBean->email_reminder_time = $callBean->email_reminder_time;
                    $newCallBean->email_reminder_sent = $callBean->email_reminder_sent;
                    $newCallBean->outlook_id = $callBean->outlook_id;
                    $newCallBean->accept_status_users = $callBean->accept_status_users;
                    $newCallBean->contact_id = $callBean->contact_id;
                    $newCallBean->repeat_type = $callBean->repeat_type;
                    $newCallBean->repeat_interval = $callBean->repeat_interval;
                    $newCallBean->repeat_dow = $callBean->repeat_dow;
                    $newCallBean->repeat_until = $callBean->repeat_until;
                    $newCallBean->repeat_count = $callBean->repeat_count;
                    $newCallBean->repeat_selector = $callBean->repeat_selector;
                    $newCallBean->repeat_ordinal = $callBean->repeat_ordinal;
                    $newCallBean->repeat_unit = $callBean->repeat_unit;
                    $newCallBean->repeat_parent_id = $callBean->repeat_parent_id;
                    $newCallBean->recurrence_id = $callBean->recurrence_id;
                    $newCallBean->recurring_source = $callBean->recurring_source;
                    $newCallBean->invitees = $callBean->invitees;
                    $newCallBean->send_invites = $callBean->send_invites;
                    $newCallBean->auto_invite_parent = $callBean->auto_invite_parent;
                    $newCallBean->call_band_c = $callBean->call_band_c;
                    $newCallBean->hours_of_call_c = $callBean->hours_of_call_c;
                    $newCallBean->callcounter_c = $callBean->callcounter_c;
                    $newCallBean->date_start_report_c = $callBean->date_start_report_c;
                    $newCallBean->save_for_later_c = $callBean->save_for_later_c;
                    $newCallBean->sales_process_c = $callBean->sales_process_c;
                    $newCallBean->outome_comment_c = $callBean->outome_comment_c;
                    $newCallBean->outcome_c = $callBean->outcome_c;
                    $newCallBean->not_proceeding_reason_c = $callBean->not_proceeding_reason_c;
                    $newCallBean->brand_c = $callBean->brand_c;
                    $newCallBean->parent_type = 'Opportunities';
                    $newCallBean->parent_name = $opportunitiesBean->name;
                    $newCallBean->parent_id = $opportunitiesBean->id;
                    $newCallBean->brand_c = $callBean->brand_c;
                    $newCallBean->description = $callBean->description;
                    $newCallBean->call_band_c = $callBean->call_band_c;
                    $newCallBean->timestamp_start_date_c = $callBean->timestamp_start_date_c;
                    $newCallBean->internal_notes = $callBean->internal_notes;
                    $newCallBean->status = $callBean->status;
                    $newCallBean->date_start = $callBean->date_start;
                    $newCallBean->date_end = $callBean->date_end;
                    $newCallBean->assigned_user_id = $callBean->assigned_user_id;
                    $newCallBean->save();
                }
            }


            //Copy Subpanel Tasks Data from Life Lead to Opportunity Created
            if($leadBean->load_relationship('ll_life_lead_activities_1_tasks')) {
                foreach ($leadBean->ll_life_lead_activities_1_tasks->getBeans() as $taskBean) {
                     $newnoteBean = BeanFactory::newBean('Tasks');
                    $newTaskBean->name = $taskBean->name;
                    $newTaskBean->parent_type = 'Opportunities';
                    $newTaskBean->parent_name = $opportunitiesBean->name;
                    $newTaskBean->parent_id = $opportunitiesBean->id;
                    $newTaskBean->follow = $taskBean->follow;
                    $newTaskBean->description = $taskBean->description;
                    $newTaskBean->contact_id = $taskBean->contact_id;
                    $newTaskBean->date_due = $taskBean->date_due;
                    $newTaskBean->task_types_c = $taskBean->task_types_c;
                    $newTaskBean->status = $taskBean->status;
                    $newTaskBean->priority = $taskBean->priority;
                    $newTaskBean->date_start = $taskBean->date_start;
                    $newTaskBean->save();
                }
            }

            //Copy Subpanel Notess Data from Life Lead to Opportunity Created
            if($leadBean->load_relationship('ll_life_lead_activities_1_notes')) {
                foreach ($leadBean->ll_life_lead_activities_1_notes->getBeans() as $noteBean) {
                     $noteBean->parent_type = 'Opportunities';
                     $noteBean->parent_name = $opportunitiesBean->name;
                     $noteBean->parent_id = $opportunitiesBean->id;
                     $noteBean->save();
                }
            }

            //Copy Subpanel Consent Data from Life Lead to Opportunity Created
            if($leadBean->load_relationship('ll_life_lead_cons_consent_management_1')) {
                foreach ($leadBean->ll_life_lead_cons_consent_management_1->getBeans() as $consentBean) {
                    $consentBean->opportunities_cons_consent_management_1opportunities_ida = $opportunitiesBean->id;
                    $consentBean->opportunities_cons_consent_management_1_name = $opportunitiesBean->name;
                    $consentBean->save();
                }
            }

            //Copy Subpanel Documents Data from Life Lead to Opportunity Created
            if($leadBean->load_relationship('ll_life_lead_documents_1')) {
                foreach ($leadBean->ll_life_lead_documents_1->getBeans() as $docBean) {
                    $new_related_id = create_guid();
                    $query = "INSERT INTO documents_opportunities (id, date_modified, deleted, document_id, opportunity_id) VALUES ('{$new_related_id}', '{$opportunitiesBean->date_modified}', 0, '{$docBean->id}', '{$opportunitiesBean->id}')";
                    $GLOBALS['db']->query($query);
                }
            }

            $query = "SELECT * FROM emails_beans WHERE bean_id = '{$leadBean->id}' AND deleted = 0";
            $conn = $GLOBALS['db']->getConnection();
            $stmt = $conn->executeQuery($query);
            foreach($stmt->fetchAll() as $row) {
                $guid = create_guid();
                $email_id = $row['email_id'];
                $bean_id = $opportunitiesBean->id;
                $bean_module = 'Opportunities';
                $campaign_data = $row['campaign_data'];
                $date_modified = $row['date_modified'];
                $deleted = $row['deleted'];
                $sql = "INSERT INTO emails_beans (id, email_id, bean_id, bean_module, campaign_data, date_modified, deleted) VALUES ('{$guid}', '{$email_id}', '{$bean_id}', '{$bean_module}', '{$campaign_data}', '{$date_modified}', '{$deleted}');";
                $GLOBALS['db']->query($sql);
            }

        }
        return ['contact_id' => $contactsBean->id, 'opportunity_id' => $opportunitiesBean->id];
    }
}