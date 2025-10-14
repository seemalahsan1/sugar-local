<?php
 
/**
* SR-39795-DHF: Amendments to the "Recycle Dead Lead" Process Definition
*/
 
if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');
class ChangeAssignee
{
    function DoChangeAssignee(&$bean, $event, $argument)
    {
        global $timedate;
        $GLOBALS['log']->fatal('DoChangeAssignee::days in dead', $bean->id, $bean->lead_source, $bean->days_in_dead, $bean->status, $bean->fetched_row['status']);

        $statusesForRecycle = array('Dead', 'Not Interested', 'Opportunity', 'DNC');
       
        if ($bean->status != $bean->fetched_row['status'] && in_array($bean->status, $statusesForRecycle)) {
            if ($this->user_in_support_team($bean->modified_user_id) || $bean->modified_user_id == '1') {
                $GLOBALS['log']->fatal('DoChangeAssignee:: Lead is marked dead','is in support team or admin user');
                $bean->marked_dead_by_id = '1';
                $bean->date_of_dead = $timedate->nowDbDate();
            } else {
                //When lead os marked dead, set its person who marked it dead and date too.
                $GLOBALS['log']->fatal('DoChangeAssignee:: Lead is marked dead','is not in support team or admin user');
                $bean->marked_dead_by_id = $bean->modified_user_id;
                $bean->date_of_dead = $timedate->nowDbDate();
            }
        }
        if ($bean->status != $bean->fetched_row['status'] && $bean->status == 'New' && in_array($bean->fetched_row['status'], $statusesForRecycle) && $bean->lead_source != 'Conference') {
            $GLOBALS['log']->fatal('DoChangeAssignee:: Lead is recycle');
            $bean->status = 'Recycled';
        }
        if (
            in_array($bean->lead_source, [
                'Web Quote', 'Ex dependents', 'Web Contact Form', 'Conference', 'Avant Web Lead', 'Outbound',
                'Email', 'Avant Web',  'Inbound Call', 'Employee', 'Social Media', 'LEC Upload'
            ])
            &&  $bean->status != $bean->fetched_row['status'] && $bean->status == 'Recycled' && in_array($bean->fetched_row['status'], $statusesForRecycle)
        ) {
            if ($bean->days_in_dead <= 60 && $bean->marked_dead_by_id != '1' && !$this->user_in_support_team($bean->marked_dead_by_id)) {
                //When lead is recycled then set the assigned user accordingly
                $bean->assigned_user_id = $bean->marked_dead_by_id;
            } else {
                $bean->assigned_user_id = '';
            }
        }
        if ($bean->mrkto2_unsubscribed_c != $bean->fetched_row['mrkto2_unsubscribed_c'] && $bean->mrkto2_unsubscribed_c == true ) {
            /**
             * SR-40517 : Marketo-Sugar Integration: Sync Unsubscribe to "Do Not Disturb" status in Sugar
             */
            $GLOBALS['log']->fatal('DoChangeAssignee:: Lead is Do Not Disturb');
            $bean->status = 'DNC';
        }
    }
    //function to check if lead's modified is in support team "App Support Staff"
    function user_in_support_team($modified_user_id)
    {
        $team_query = "SELECT
                            count(*) as 'the_count'
                        FROM
                            teams
                                INNER JOIN
                            team_memberships ON teams.id = team_memberships.team_id
                                AND team_memberships.deleted = 0
                                INNER JOIN
                            users ON users.id = team_memberships.user_id
                                AND users.deleted = 0
                        WHERE
                            teams.name = 'App Support Staff'
                                AND teams.deleted = 0
                                AND users.id = '" . $modified_user_id . "'";
        $row = $GLOBALS['db']->fetchOne($team_query);
        $row_count = $row['the_count'];
        if ($row_count == 0) {
            return false;
        } else {
            return true;
        }
    }
}
