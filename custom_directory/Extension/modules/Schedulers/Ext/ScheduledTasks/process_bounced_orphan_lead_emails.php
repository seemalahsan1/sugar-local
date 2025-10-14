<?php
/**
 * SR/39760-Bounce back Email Handling Process
 */

use Sugarcrm\Sugarcrm\Security\Validator\Constraints\Guid;

array_push($job_strings, 'process_bounced_orphan_lead_emails');
function process_bounced_orphan_lead_emails()
{
    global $db;
    try {
        /*
         *  Get all the emails bounced back and process with empty parent.
         */
        $emails_to_process = "select id, name from emails where (parent_id is null or parent_id='') and ( name like '%Undeliver%' or name like '%Undeliverable%' or name like '%be delivered%' or name like '%been delivered%' or name like '%Delivery Status Notification%')";
        $response = $db->query($emails_to_process);
        while ($row = $db->fetchRow($response)) {
            $sql = "SELECT description AS eml_id FROM emails_text where email_id = '" . $row['id'] . "'";
            if ($row_note = $db->fetchOne($sql)) {
                $emailAddress = null;
                $string = json_encode($row_note['eml_id']);
                /**
                 * Four types of emails are being handled so far:
                 * 1- SN1NAM01FT059.mail.protection.outlook.com rejected your message to the following email addresses: Test 123 (test@123.com)
                 * 2- Delivery has failed to these recipients or groups: Test 123 (test@123.com)
                 * 3- The message you sent to test@123.com couldn't be delivered  
                 * 4- Your message to test@123.com couldn't be delivered.
                 */
                // Match email address using preg_match

                $emailAddress = extractEmailAddresses($string);
                $email_subject = $row['name'];
                if (!empty($emailAddress)) {
                    //Fetching lead detail linked to that email
                    $lead_query = 'SELECT 
                                        email_addr_bean_rel.bean_id as "lead_id" , leads.assigned_user_id as "lead_assignee"
                                    FROM
                                        email_addr_bean_rel
                                            INNER JOIN
                                        email_addresses ON email_addr_bean_rel.email_address_id = email_addresses.id
                                        inner join leads on email_addr_bean_rel.bean_id=leads.id
                                    WHERE
                                        email_addr_bean_rel.bean_module = "Leads"
                                            AND email_addresses.email_address = "' . trim($emailAddress) . '"
                                            AND email_addr_bean_rel.deleted = 0
                                            AND email_addresses.deleted = 0
                                    ORDER BY leads.date_modified DESC';

                    if ($lead_info = $db->fetchOne($lead_query)) {
                        // Updating  parent_id and assignee on email if its relevent to lead.
                        $lead_assignee = findAssignee($lead_info['lead_id'],$email_subject,$lead_info['lead_assignee']);
                        $email_update_query = 'UPDATE emails 
                                                SET 
                                                    parent_id = "' . $lead_info['lead_id'] . '",
                                                    parent_type = "Leads",
                                                    assigned_user_id = "' . $lead_assignee . '"
                                                WHERE
                                                    id = "' . $row['id'] . '"';                              
                        $db->query($email_update_query);
                        $random_id = create_guid();
                        $db->query("Replace into emails_beans(id,email_id,bean_id,bean_module,date_modified,deleted) VALUES ('".$random_id."','". $row['id']."','".$lead_info['lead_id']."','Leads',now(),0)");
                    }
                }
            }
        }
        return true;
    } catch (Exception $e) {
        $GLOBALS['log']->fatal('Error while running scheduler :: process_bounced_orphan_lead_emails:: ' . $e->getTraceAsString());
        return false;
    }
}

function extractEmailAddresses($string)
{
    $emailAddress = null;
    $string = str_replace('<br \/>', '', $string);
    $string = str_replace('\r\n' , '', $string);
    $string = str_replace('\n' , ' ', $string);
    // Define patterns to match different email-related phrases
    $patterns = array(
        '/\(([^()]+@[^()]+)\)/', // Match email addresses within parentheses
        '/rejected your message to the following email addresses:\s*([^()]+@[^()]+)/', // Match email addresses after specific phrase
        '/Delivery has failed to these recipients or groups:\s*([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+)/', // General pattern to match email addresses with a domain
        '/The following recipient\(s\) could not be reached:\s*([^<>\s]+)/',
        '/The message you sent to\s*([^@]+@[^ ]+)\s*couldn\'t be delivered/', // Match email addresses after specific phrase
        '/The message you sent to\s*([^@]+@[^ ]+)\s*hasn\'t been delivered/', // Match email addresses after specific phrase
        '/Your message to\s*([^@]+@[^ ]+)\s*couldn\'t be delivered/', // Match email addresses after specific phrase
        '/error occurred while trying to deliver the mail to the following recipients:\s*([^()]+@[^()]+)/',
        '/Delivery has failed to these recipients or groups:\s*([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+)/', // General pattern to match email addresses with a domain  
    );

    // Loop through each pattern and attempt to extract email addresses
    foreach ($patterns as $pattern) {
        preg_match($pattern, $string, $matches);
        if (!empty($matches[1])) {
            $emailAddress = filter_var($matches[1], FILTER_SANITIZE_EMAIL);
        }
    }
    return $emailAddress; // Return null if no email address is found
}

function findAssignee($lead_id, $email_subject, $lead_assignee)
{
    global $db;
    $assignee = null;
    // Find matching email using subject line
    $query =  'SELECT 
                    created_by as lead_assignee
                FROM
                    emails
                WHERE
                        deleted = 0 
                        AND TRIM("' . $email_subject . '") LIKE CONCAT("%", TRIM(name), "%")
                        AND parent_id = "' . $lead_id . '"
                        AND parent_type = "Leads"
                        AND TRIM(name) NOT LIKE "%Undeliver%"
                        AND TRIM(name) NOT LIKE "%be delivered%"
                        AND TRIM(name) NOT LIKE "%been delivered%"
                        AND TRIM(name) NOT LIKE "%Delivery Status Notification%"
                ORDER BY date_entered DESC
                LIMIT 0 , 1 ' ;
    $result = $db->query($query);
    while ($row = $db->fetchByAssoc($result)) {
        $assignee  = $row['lead_assignee'];
    }
    if ($assignee == null) {
        //Find the latest email related to lead
        $query =    "SELECT 
                        created_by as lead_assignee
                    FROM
                        emails
                    WHERE
                        deleted = 0 AND parent_id = '" . $lead_id . "'
                            AND parent_type = 'Leads'
                    ORDER BY date_entered DESC
                    LIMIT 0 , 1 ";
        $result = $db->query($query);
        while ($row = $db->fetchByAssoc($result)) {
            $assignee  = $row['lead_assignee'];
        }
    }
    if ($assignee == null) {
        //assignee leads assignee to email if above options doesnot work
        $assignee = $lead_assignee;
    }
    return $assignee;
}