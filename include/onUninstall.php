<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

function xoops_module_uninstall_tad_meeting($module)
{
    $date   = date('Ymd');
    $source = XOOPS_ROOT_PATH . '/uploads/tad_meeting';
    $target = XOOPS_ROOT_PATH . "/uploads/tad_meeting_bak_{$date}";
    if (is_dir($source) && !file_exists($target)) {
        rename($source, $target);
    }

    return true;
}
