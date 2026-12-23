<?php

use XoopsModules\Tadtools\Utility;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

use XoopsModules\Tad_meeting\Update;

if (!class_exists('XoopsModules\Tad_meeting\Update')) {
    include dirname(__DIR__) . '/preloads/autoloader.php';
}
function xoops_module_update_tad_meeting($module, $old_version)
{
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_meeting');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_meeting/file');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_meeting/tmp');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_meeting/image');
    Utility::mk_dir(XOOPS_ROOT_PATH . '/uploads/tad_meeting/image/.thumbs');

    Update::chk_go_fc_tag();
    Update::chk_go_permission();
    Update::add_files_center_index();
    Update::upgrade_schema_and_indexes();
    Update::add_manual_sort_column();

    return true;
}
