<?php

$hook_array['after_save'][] = Array(
    1,
    'Update Sold By in Lead for a specific email',
    'custom/modules/Emails/UpdateSoldByInLead.php',
    'UpdateSoldByInLead',
    'updateSoldBy'
);
