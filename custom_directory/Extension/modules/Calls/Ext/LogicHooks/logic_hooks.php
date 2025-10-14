<?php

$hook_array['after_save'][] = Array(
    70,
    'copy Outcomes To Parent Record',
    'custom/include/CRMStrategy/LogicHook_Classes/Calls/copyOutcomesToParentRecord.php',
    'copyOutcomesToParentRecord',
    'do_CopyOutcomesToParentRecord'
);