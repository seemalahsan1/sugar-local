<?php
/**
 * SR-39497: Agents able to assign leads to DFS Staff
 */
class CustomPersonFilterApi extends PersonFilterApi
{
    /**
     * This customization makes sure to not show the users(admin/nonadmin) from a role (Sales Agent/ DFS Staff) to 
     * current user in opposite role (Sales Agent/ DFS Staff) so that users from other roles canot be assigned by the current user.
     */
    public function filterListSetup(ServiceBase $api, array $args, $acl = 'list')
    {
        global $current_user;

        list($args, $q, $options, $seed) =  parent::filterListSetup($api, $args, $acl);

        $sales_agent_role_name = $this->get_role_name('Sales Agent');
        $dfs_staff_role_name = $this->get_role_name('DFS Staff');

        if (!$current_user->isAdmin()) {
            if ($this->user_is_in_target_role($current_user->id, $sales_agent_role_name)) {
                $q->where()->notIn('id', $this->users_in_target_role($dfs_staff_role_name));
            }
            if ($this->user_is_in_target_role($current_user->id, $dfs_staff_role_name)) {
                $q->where()->notIn('id', $this->users_in_target_role($sales_agent_role_name));
            }
        }
        return  array($args, $q, $options, $seed);
    }

    // function to get list of users in target role
    public function users_in_target_role($target_role)
    {
        global $db;
        $res = [];
        $result =   $db->query("SELECT 
                      users.id as 'id'
                    FROM
                        users
                            INNER JOIN
                        acl_roles_users ON acl_roles_users.user_id = users.id
                            AND acl_roles_users.deleted = 0
                            INNER JOIN
                        acl_roles ON acl_roles.id = acl_roles_users.role_id
                            AND acl_roles.deleted = 0
                    WHERE
                         users.deleted = 0
                        and acl_roles.name = '" . $target_role . "' ");
        while ($row = $db->fetchByAssoc($result)) {
            $res[] = $row['id'];
        }
        return $res;
    }

    //function to check if provided user id is in target role or not
    public function user_is_in_target_role($user_id, $target_role)
    {
        global $db;
        $res = false;
        $result =   $db->query("SELECT 
                      count(*) as count_user
                    FROM
                        users
                            INNER JOIN
                        acl_roles_users ON acl_roles_users.user_id = users.id
                            AND acl_roles_users.deleted = 0
                            INNER JOIN
                        acl_roles ON acl_roles.id = acl_roles_users.role_id
                            AND acl_roles.deleted = 0
                    WHERE
                        users.id = '" . $user_id . "' AND users.deleted = 0
                        and acl_roles.name = '" . $target_role . "' ");
        $row = $result->fetch_assoc();
        if ($row['count_user'] > 0) {
            $res = true;
        }
        return $res;
    }

    //function to get the confugred role name based on param
    public function get_role_name($param_name)
    {
        global $db;
        $param_query = "select parameter_value from cp_configuration_parameters where name='" . $param_name . "'";
        $param_query_result = $db->query($param_query);
        $row = $param_query_result->fetch_assoc();
        return $row['parameter_value'];
    }
}
