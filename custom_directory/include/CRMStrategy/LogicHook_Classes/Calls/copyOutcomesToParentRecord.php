<?php

if (!defined('sugarEntry') || !sugarEntry) die('Not A Valid Entry Point');

class copyOutcomesToParentRecord
{
  static $already_ran = false;
  static $already_ran_for_id = 0;

  function do_CopyOutcomesToParentRecord($bean, $events, $arguments)
  {
    if (self::$already_ran == true && self::$already_ran_for_id == $bean->id) 
    {
      $GLOBALS['log']->fatal('Already run');
      return true;
    }
    self::$already_ran = true;
    self::$already_ran_for_id = $bean->id;
    
    $GLOBALS['log']->fatal('in call copyOutcomesToParentRecord handling logic hook for call id '.$bean->id);
    // find bean teams
    $team_id = $bean->team_id;
    //$GLOBALS['log']->fatal('team_id is '.$team_id);
    $sql = "SELECT t.id, t.name FROM teams t WHERE t.name = 'DFS' AND t.deleted = 0 AND t.id = '".$team_id."'";
    //$GLOBALS['log']->fatal('sql is '.$sql);
    $result = $bean->db->query($sql);
    $row = $bean->db->fetchByAssoc($result);
    if (empty($row)) {
      //$GLOBALS['log']->fatal('team is not DFS');
      return true;
    }
    //$GLOBALS['log']->fatal('team is DFS');

    //get parent record
    $parent_type = $bean->parent_type;
    //$GLOBALS['log']->fatal('parent_type is '.$parent_type);
    if ($parent_type != 'LL_Life_Lead' && $parent_type != 'Opportunities') {
      //$GLOBALS['log']->fatal('parent_type is not Leads or Opportunities');
      return true;
    }
    $parent_id = $bean->parent_id;
    //$GLOBALS['log']->fatal('parentBean is '.$parent_type.' : '.$parent_id);
    $parentBean = BeanFactory::getBean($parent_type, $parent_id, array('disable_row_level_security' => true));
    if (empty($parentBean)) {
      //$GLOBALS['log']->fatal('parentBean is empty');
      return true;
    }
    // log $parent_type, $parent_id and name
    $GLOBALS['log']->fatal('in call copyOutcomesToParentRecord parentBean is '.$parent_type.' : '.$parent_id.' - '.$parentBean->first_name.' '.$parentBean->last_name);
    //values in bean
    // $parentBean->sales_process_c = $bean->sales_process_c;
    $parentBean->outcome_c = $bean->outcome_c;
    $parentBean->outcome_comment_c = $bean->outcome_comment_c;
    $parentBean->outcome_comment_c = $bean->outome_comment_c;//misspelled in the database
    $parentBean->not_proceeding_reason_c = $bean->not_proceeding_reason_c;
    $GLOBALS['log']->fatal('in call copyOutcomesToParentRecord parentBean before save');
    $parentBean->save();
    $GLOBALS['log']->fatal('in call copyOutcomesToParentRecord parentBean is saved');
    return true;
  }
}

?>