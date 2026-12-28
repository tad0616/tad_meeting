<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
if (!class_exists(Utility::class)) {
    $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
    if (is_file($autoloader)) {
        require_once $autoloader;
    }
}
xoops_loadLanguage('main', 'tadtools');
// 關閉除錯訊息
header('HTTP/1.1 200 OK');
$xoopsLogger->activated = false;

//排序須以 POST 送出並通過權杖驗證（Ztree 會帶入權杖，不清除以便連續送出）
if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    exit(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}
$sn   = Request::getInt('tad_meeting_cate_sn');
$sort = Request::getInt('sort');
if (empty($sn)) {
    exit(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}

$sql = 'UPDATE `' . $xoopsDB->prefix('tad_meeting_cate') . '` SET `tad_meeting_cate_sort`=? WHERE `tad_meeting_cate_sn`=?';
Utility::query($sql, 'ii', [$sort, $sn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

echo _TAD_SORTED . ' (' . date('Y-m-d H:i:s') . ') ';
