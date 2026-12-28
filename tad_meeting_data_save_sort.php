<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
require_once dirname(dirname(__DIR__)) . '/mainfile.php';
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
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

//排序須以 POST 送出並通過權杖驗證（不清除權杖，可連續排序）
if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check(false)) {
    http_response_code(403);
    exit(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}

$tr = Request::getArray('tr');
if (empty($tr) || !is_array($tr)) {
    exit(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
}

$sort          = 1;
$sort_perm_arr = [];
$meeting_sn_arr = [];
foreach ($tr as $tad_meeting_data_sn) {
    $tad_meeting_data_sn = (int) $tad_meeting_data_sn;
    if (empty($tad_meeting_data_sn)) {
        continue;
    }
    //逐筆核對報告所屬會議分類的排序權限
    $sql    = 'SELECT b.`tad_meeting_cate_sn`, b.`tad_meeting_sn` FROM `' . $xoopsDB->prefix('tad_meeting_data') . '` AS a JOIN `' . $xoopsDB->prefix('tad_meeting') . '` AS b ON a.`tad_meeting_sn` = b.`tad_meeting_sn` WHERE a.`tad_meeting_data_sn` = ?';
    $result = Utility::query($sql, 'i', [$tad_meeting_data_sn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    list($tad_meeting_cate_sn, $tad_meeting_sn) = $xoopsDB->fetchRow($result) ?: [0, 0];
    if (empty($tad_meeting_cate_sn)) {
        continue;
    }
    if (!isset($sort_perm_arr[$tad_meeting_cate_sn])) {
        $sort_perm_arr[$tad_meeting_cate_sn] = Utility::power_chk('sort_meeting', $tad_meeting_cate_sn);
    }
    if (!$sort_perm_arr[$tad_meeting_cate_sn]) {
        http_response_code(403);
        exit(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    }

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_meeting_data') . '` SET `tad_meeting_data_sort`=? WHERE `tad_meeting_data_sn`=?';
    Utility::query($sql, 'ii', [$sort, $tad_meeting_data_sn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');

    $meeting_sn_arr[(int) $tad_meeting_sn] = (int) $tad_meeting_sn;
    $sort++;
}

//自動排序模式下手動調整過的會議，標記為已微調（自訂排序不需標記）
if ('tad_meeting_data_sort' !== ($xoopsModuleConfig['orderby'] ?? '')) {
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_meeting') . '` SET `tad_meeting_manual_sort`=1 WHERE `tad_meeting_sn`=?';
    foreach ($meeting_sn_arr as $tad_meeting_sn) {
        Utility::query($sql, 'i', [$tad_meeting_sn]) or die(_TAD_SORT_FAIL . ' (' . date('Y-m-d H:i:s') . ')');
    }
}
echo _TAD_SORTED . ' (' . date('Y-m-d H:i:s') . ')';
