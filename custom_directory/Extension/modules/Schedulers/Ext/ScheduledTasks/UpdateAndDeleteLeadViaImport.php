<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

array_push($job_strings, 'UpdateAndDeleteLeadViaImport');

function UpdateAndDeleteLeadViaImport()
{
    $GLOBALS['log']->fatal("In CRN Schedule ImportLeadsScheduler");

    $filepathSql = "SELECT parameter_value FROM cp_configuration_parameters WHERE name = 'Update & Delete Leads via Import - File Path' AND deleted = 0";
    $filepathRes = $GLOBALS['db']->query($filepathSql);

    if ($filepathRes->num_rows > 0) {
        $filepathRow = $GLOBALS['db']->fetchByAssoc($filepathRes);
        if (!empty($filepathRow['parameter_value'])) {
            $filepath = $filepathRow['parameter_value'];
            $pathinfo = pathinfo($filepath);
            $GLOBALS['log']->fatal($filepath, 'path Reading CSV');

            if (file_exists($filepath) && $pathinfo['extension'] == "csv") {
                $content = file_get_contents($filepath);
                $uids = [];

                foreach (csv_content_parser($content) as $fields) {
                    if (!empty($fields[1]) && trim($fields[1], '\"') !== 'UID') {
                        $uid = trim($fields[1], '\"');
                        if (!in_array($uid, $uids)) {
                            $uids[] = $uid;
                        }
                    }
                }

                $GLOBALS['log']->fatal("Total UIDs found: " . count($uids));

                // Process in chunks of 100
                $chunks = array_chunk($uids, 100);
                foreach ($chunks as $chunkIndex => $chunk) {
                    $GLOBALS['log']->fatal("Processing chunk " . ($chunkIndex + 1));
                    foreach ($chunk as $UID) {
                        $get_lead_sql = "SELECT * FROM leads INNER JOIN leads_cstm ON id = id_c WHERE deleted = 0 AND uid_c = '$UID' ORDER BY date_entered ASC";
                        $get_lead_sql_result = $GLOBALS['db']->query($get_lead_sql);
                        $GLOBALS['log']->fatal($get_lead_sql);

                        $count = 0;
                        $parent_lead = null;

                        while ($row = $GLOBALS['db']->fetchByAssoc($get_lead_sql_result)) {
                            $count++;
                            if ($count == 1) {
                                $parent_lead = BeanFactory::getBean('Leads', $row['id']);
                                continue;
                            }

                            $copy_from_lead = BeanFactory::getBean('Leads', $row['id']);
                            foreach (array_keys($row) as $field) {
                                if (!empty($copy_from_lead->{$field}) && !in_array($field, ['id', 'id_c', 'deleted', 'date_entered', 'date_modified', 'modified_user_id', 'created_by'])) {
                                    $parent_lead->{$field} = $copy_from_lead->{$field};
                                }
                            }

                            $parent_lead->lead_copied_from_c = $copy_from_lead->id;
                            
                            // Set flag to prevent logic hooks from running during merge
                            $parent_lead->from_merged_bean = 100;
                            $parent_lead->save();
                            transferLinkedRecords($copy_from_lead, $parent_lead);
                            $copy_from_lead->deleted = 1;
                            // Set flag to prevent logic hooks from running during deletion
                            $copy_from_lead->from_merged_bean = 100;
                            $copy_from_lead->save();

                            $GLOBALS['db']->query("UPDATE leads_contacts_1_c SET deleted = 1 WHERE leads_contacts_1leads_ida = '{$copy_from_lead->id}'");
                            $GLOBALS['db']->query("UPDATE contacts
                                INNER JOIN leads_contacts_1_c ON contacts.id = leads_contacts_1_c.leads_contacts_1contacts_idb 
                                SET contacts.deleted = 0
                                WHERE leads_contacts_1_c.leads_contacts_1leads_ida = '{$copy_from_lead->id}'");
                        }
                    }
                }
            }
        }
    }

    return true;
}


function transferLinkedRecords($copied_from_lead, $parent_lead)
{
    // Define relationship table mappings for direct database updates
    $relationship_tables = [
        'calls' => [
            'table' => 'calls',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'tasks' => [
            'table' => 'tasks',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'notes' => [
            'table' => 'notes',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'emails' => [
            'table' => 'emails',
            'parent_id_field' => 'parent_id',
            'parent_type_field' => 'parent_type',
            'parent_type_value' => 'Leads'
        ],
        'leads_contacts_1' => [
            'table' => 'leads_contacts_1_c',
            'parent_id_field' => 'leads_contacts_1leads_ida',
            'parent_type_field' => null,
            'parent_type_value' => null
        ],
        'leads_crd_cardtoken_1' => [
            'table' => 'leads_crd_cardtoken_1_c',
            'parent_id_field' => 'leads_crd_cardtoken_1leads_ida',
            'parent_type_field' => null,
            'parent_type_value' => null
        ],
        'leads_rq_rate_quote_1' => [
            'table' => 'leads_rq_rate_quote_1_c',
            'parent_id_field' => 'leads_rq_rate_quote_1leads_ida',
            'parent_type_field' => null,
            'parent_type_value' => null
        ]
    ];

    $GLOBALS['log']->fatal("Starting relationship transfer from Lead ID: {$copied_from_lead->id} to Lead ID: {$parent_lead->id}");

    foreach ($relationship_tables as $rel_name => $rel_config) {
        try {
            $table = $rel_config['table'];
            $parent_id_field = $rel_config['parent_id_field'];
            $parent_type_field = $rel_config['parent_type_field'];
            $parent_type_value = $rel_config['parent_type_value'];

            // Build the SQL update query
            if ($parent_type_field) {
                // For tables with parent_type field (calls, tasks, notes, emails)
                $update_sql = "UPDATE {$table} SET {$parent_id_field} = '{$parent_lead->id}' 
                              WHERE {$parent_id_field} = '{$copied_from_lead->id}' 
                              AND {$parent_type_field} = '{$parent_type_value}' 
                              AND deleted = 0";
            } else {
                // For relationship tables without parent_type field
                $update_sql = "UPDATE {$table} SET {$parent_id_field} = '{$parent_lead->id}' 
                              WHERE {$parent_id_field} = '{$copied_from_lead->id}' 
                              AND deleted = 0";
            }

            $GLOBALS['log']->fatal("Executing SQL for {$rel_name}: {$update_sql}");
            $result = $GLOBALS['db']->query($update_sql);
            
            if ($result) {
                $affected_rows = $GLOBALS['db']->getAffectedRowCount($result);
                $GLOBALS['log']->fatal("Successfully transferred {$affected_rows} records for relationship: {$rel_name}");
            } else {
                $GLOBALS['log']->fatal("Failed to transfer records for relationship: {$rel_name}");
            }

        } catch (Exception $e) {
            $GLOBALS['log']->fatal("Error transferring relationship {$rel_name}: " . $e->getMessage());
        }
    }

    // Handle campaigns relationship separately (many-to-many)
    try {
        $campaign_sql = "UPDATE campaigns_leads SET lead_id = '{$parent_lead->id}' 
                        WHERE lead_id = '{$copied_from_lead->id}' 
                        AND deleted = 0";
        $GLOBALS['log']->fatal("Executing campaign transfer SQL: {$campaign_sql}");
        $result = $GLOBALS['db']->query($campaign_sql);
        
        if ($result) {
            $affected_rows = $GLOBALS['db']->getAffectedRowCount($result);
            $GLOBALS['log']->fatal("Successfully transferred {$affected_rows} campaign relationships");
        }
    } catch (Exception $e) {
        $GLOBALS['log']->fatal("Error transferring campaign relationships: " . $e->getMessage());
    }

    // Handle activity_logs if it exists (check table structure first)
    try {
        $activity_log_sql = "UPDATE activity_logs SET parent_id = '{$parent_lead->id}' 
                           WHERE parent_id = '{$copied_from_lead->id}' 
                           AND parent_type = 'Leads' 
                           AND deleted = 0";
        $GLOBALS['log']->fatal("Executing activity log transfer SQL: {$activity_log_sql}");
        $result = $GLOBALS['db']->query($activity_log_sql);
        
        if ($result) {
            $affected_rows = $GLOBALS['db']->getAffectedRowCount($result);
            $GLOBALS['log']->fatal("Successfully transferred {$affected_rows} activity log records");
        }
    } catch (Exception $e) {
        $GLOBALS['log']->fatal("Error transferring activity logs (table may not exist): " . $e->getMessage());
    }

    $GLOBALS['log']->fatal("Completed relationship transfer from Lead ID: {$copied_from_lead->id} to Lead ID: {$parent_lead->id}");
}
