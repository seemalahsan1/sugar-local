<?php

$hook_array['before_save'][] = Array(
    1,
    'Set relation to parent based on email subject',
    'custom/modules/Emails/EmailParentLink.php',
    'EmailParentLink',
    'linkEmailToParent'
);
