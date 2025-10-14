<?php

$hook_array['after_save'][] = Array(
    1,
    'Update Sold By in Lead for MAF Save for Later Link email',
    'custom/modules/Emails/updateSoldByforMAFLink.php',
    'updateSoldByforMAFLink',
    'updateSoldBy'
);