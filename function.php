<?php

use Xmf\Request;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\Utility;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

if (!class_exists(Utility::class)) {
    $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
    if (is_file($autoloader)) {
        require_once $autoloader;
    }
}

//判斷是否對該模組有管理權限
if (!isset($tad_meeting_adm)) {
    $tad_meeting_adm = isset($xoopsUser) && \is_object($xoopsUser) ? $xoopsUser->isAdmin() : false;
}
/********************* 自訂函數 *********************/
//目前入口檔名（避免直接輸出 $_SERVER['PHP_SELF']）
function tad_meeting_self()
{
    return false !== strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') ? 'main.php' : 'index.php';
}

//附件工具，TadTools 版本不足時提示升級
function tad_meeting_files()
{
    if (!class_exists(TadFiles::class)) {
        $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
        if (is_file($autoloader)) {
            require_once $autoloader;
        }
    }
    if (!class_exists(TadFiles::class)) {
        xoops_loadLanguage('main', 'tad_meeting');
        redirect_header(XOOPS_URL . '/', 5, _MD_TADMEETIN_NEED_TADTOOLS);
    }

    return TadFiles::module('tad_meeting');
}

//狀態變更操作須以 POST 送出並通過 XOOPS 安全權杖驗證
function tad_meeting_check_token($redirect = '')
{
    if ('POST' !== ($_SERVER['REQUEST_METHOD'] ?? '') || !$GLOBALS['xoopsSecurity']->check()) {
        redirect_header($redirect ?: tad_meeting_self(), 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
    }
}

//刪除確認改以 POST 送出，權杖放在 POST body
function tad_meeting_delete_confirm($func_name, $url, $var)
{
    $SweetAlert2 = new SweetAlert2();
    $SweetAlert2->setVar('method', 'post');
    $parts = parse_url($url);
    parse_str($parts['query'] ?? '', $fields);
    unset($fields[$var]);
    $fields['XOOPS_TOKEN_REQUEST'] = $GLOBALS['xoopsSecurity']->createToken();
    $fields[] = $var;
    $SweetAlert2->render($func_name, $parts['path'] ?? $url, $fields);
}

//目前使用者有指定分類權限的分類編號；模組管理員回傳 null 表示全部
function tad_meeting_perm_cate_ids($perm_name)
{
    global $xoopsDB, $xoopsUser;
    $modhandler = xoops_gethandler('module');
    $module     = $modhandler->getByDirname('tad_meeting');
    if (!is_object($module)) {
        return [];
    }
    $module_id = (int) $module->mid();
    if (is_object($xoopsUser) && $xoopsUser->isAdmin($module_id)) {
        return null;
    }
    $groups = is_object($xoopsUser) ? array_map('intval', (array) $xoopsUser->getGroups()) : [XOOPS_GROUP_ANONYMOUS];
    if (empty($groups)) {
        return [];
    }
    $in_marks = implode(',', array_fill(0, count($groups), '?'));
    $sql      = 'SELECT `gperm_itemid` FROM `' . $xoopsDB->prefix('group_permission') . "` WHERE `gperm_modid` = ? AND `gperm_name` = ? AND `gperm_groupid` IN ({$in_marks})";
    $result   = Utility::query($sql, 'is' . str_repeat('i', count($groups)), array_merge([$module_id, (string) $perm_name], $groups)) or Utility::web_error($sql, __FILE__, __LINE__);
    $ids      = [];
    while (list($itemid) = $xoopsDB->fetchRow($result)) {
        $ids[] = (int) $itemid;
    }

    return array_values(array_unique($ids));
}

//清理匯出檔名，避免路徑字元影響寫入路徑
function tad_meeting_safe_filename($filename, $fallback = 'meeting')
{
    $filename = preg_replace('#[\\\\/:*?"<>|\x00-\x1F]#u', '-', (string) $filename);
    $filename = trim(str_replace(' ', '', (string) $filename), '.');
    $filename = mb_substr($filename, 0, 100);

    return '' === $filename ? $fallback : $filename;
}

//將報告內容轉為安全 HTML：全部跳脫、保留換行，並把網址轉為可點選連結
function tad_meeting_content_html($text)
{
    $text = (string) $text;
    if ('' === $text) {
        return '';
    }

    $pattern = '~(?:https?://|www\.)[^\s<>"\'（）【】「」『』、。，！？；：…\p{Han}]+~iu';
    if (!preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE)) {
        return nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));
    }

    $html   = '';
    $offset = 0;
    foreach ($matches[0] as [$url, $pos]) {
        //移除結尾標點，右括號多於左括號時逐一移除
        $url = rtrim($url, '.,;:!?');
        while (')' === substr($url, -1) && substr_count($url, '(') < substr_count($url, ')')) {
            $url = substr($url, 0, -1);
        }
        if (in_array(strtolower($url), ['http://', 'https://', 'www.'], true)) {
            continue;
        }

        $href = 0 === stripos($url, 'www.') ? 'https://' . $url : $url;
        $html .= htmlspecialchars(substr($text, $offset, $pos - $offset), ENT_QUOTES, 'UTF-8');
        $html .= '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">'
            . htmlspecialchars($url, ENT_QUOTES, 'UTF-8')
            . '<span class="visually-hidden">' . htmlspecialchars(_MD_TADMEETIN_NEW_WINDOW, ENT_QUOTES, 'UTF-8') . '</span></a>';
        $offset = $pos + strlen($url);
    }
    $html .= htmlspecialchars(substr($text, $offset), ENT_QUOTES, 'UTF-8');

    return nl2br($html);
}

/**
 * @param string $tad_meeting_sn
 * @param string $tad_meeting_cate_sn
 */

//tad_meeting編輯表單
function tad_meeting_form($tad_meeting_sn = '', $tad_meeting_cate_sn = '')
{
    global $xoopsDB, $xoopsTpl, $xoopsModuleConfig, $xoTheme, $tad_meeting_adm;

    $xoTheme->addScript('modules/tadtools/My97DatePicker/WdatePicker.js');

    //抓取預設值
    if (!empty($tad_meeting_sn)) {
        $DBV = get_tad_meeting($tad_meeting_sn);
        if (empty($DBV)) {
            redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
        }
        //修改既有會議：以原資料所屬分類判斷建立權限
        $create_meeting = Utility::power_chk('create_meeting', $DBV['tad_meeting_cate_sn']);
    } else {
        $DBV = [];
        //新增會議：任一分類有建立權限即可開啟表單
        $create_cate_ids = tad_meeting_perm_cate_ids('create_meeting');
        $create_meeting  = null === $create_cate_ids || !empty($create_cate_ids);
    }
    $xoopsTpl->assign('create_meeting', $create_meeting);

    if (!$tad_meeting_adm and !$create_meeting) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    //預設值設定

    //設定 tad_meeting_sn 欄位的預設值
    $tad_meeting_sn = !isset($DBV['tad_meeting_sn']) ? $tad_meeting_sn : $DBV['tad_meeting_sn'];
    $xoopsTpl->assign('tad_meeting_sn', $tad_meeting_sn);
    //設定 tad_meeting_title 欄位的預設值
    $tad_meeting_title = !isset($DBV['tad_meeting_title']) ? '' : $DBV['tad_meeting_title'];
    $xoopsTpl->assign('tad_meeting_title', $tad_meeting_title);
    //設定 tad_meeting_cate_sn 欄位的預設值
    $tad_meeting_cate_sn = !isset($DBV['tad_meeting_cate_sn']) ? $tad_meeting_cate_sn : $DBV['tad_meeting_cate_sn'];
    $xoopsTpl->assign('tad_meeting_cate_sn', $tad_meeting_cate_sn);
    //設定 tad_meeting_datetime 欄位的預設值
    $tad_meeting_datetime = !isset($DBV['tad_meeting_datetime']) ? date('Y-m-d H:i') : $DBV['tad_meeting_datetime'];
    $xoopsTpl->assign('tad_meeting_datetime', $tad_meeting_datetime);
    //設定 tad_meeting_place 欄位的預設值
    $tad_meeting_place = !isset($DBV['tad_meeting_place']) ? '' : $DBV['tad_meeting_place'];
    $xoopsTpl->assign('tad_meeting_place', $tad_meeting_place);
    //設定 tad_meeting_chairman 欄位的預設值
    $tad_meeting_chairman = !isset($DBV['tad_meeting_chairman']) ? '' : $DBV['tad_meeting_chairman'];
    $xoopsTpl->assign('tad_meeting_chairman', $tad_meeting_chairman);
    //設定 tad_meeting_note 欄位的預設值
    $tad_meeting_note = !isset($DBV['tad_meeting_note']) ? '' : $DBV['tad_meeting_note'];
    $xoopsTpl->assign('tad_meeting_note', $tad_meeting_note);

    $op = empty($tad_meeting_sn) ? 'insert_tad_meeting' : 'update_tad_meeting';
    //$op = "replace_tad_meeting";

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    //會議類別
    $sql    = 'SELECT `tad_meeting_cate_sn`, `tad_meeting_cate_title` FROM `' . $xoopsDB->prefix('tad_meeting_cate') . '` ORDER BY `tad_meeting_cate_sort`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $create_cate_ids                   = tad_meeting_perm_cate_ids('create_meeting');
    $i                                 = 0;
    $tad_meeting_cate_sn_options_array = [];
    while (list($tad_meeting_cate_sn, $tad_meeting_cate_title) = $xoopsDB->fetchRow($result)) {
        if (null !== $create_cate_ids && !in_array((int) $tad_meeting_cate_sn, $create_cate_ids, true)) {
            continue;
        }
        $tad_meeting_cate_sn_options_array[$i]['tad_meeting_cate_sn']    = $tad_meeting_cate_sn;
        $tad_meeting_cate_sn_options_array[$i]['tad_meeting_cate_title'] = $tad_meeting_cate_title;
        $i++;
    }
    $xoopsTpl->assign('tad_meeting_cate_sn_options', $tad_meeting_cate_sn_options_array);

    //加入Token安全機制
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
    $token      = new \XoopsFormHiddenToken();
    $token_form = $token->render();
    $xoopsTpl->assign('token_form', $token_form);
    $xoopsTpl->assign('action', tad_meeting_self());
    $xoopsTpl->assign('next_op', $op);

    $meeting_place_arr = [];
    $meeting_place     = explode(';', (string) ($xoopsModuleConfig['meeting_place'] ?? ''));
    foreach ($meeting_place as $value) {
        $meeting_place_arr[] = trim($value);
    }
    $xoopsTpl->assign('meeting_place', $meeting_place_arr);
}

//新增資料到tad_meeting中
function insert_tad_meeting()
{
    global $xoopsDB, $tad_meeting_adm;

    $tad_meeting_sn       = Request::getInt('tad_meeting_sn');
    $tad_meeting_title    = Request::getString('tad_meeting_title');
    $tad_meeting_cate_sn  = Request::getInt('tad_meeting_cate_sn');
    $tad_meeting_datetime = Request::getString('tad_meeting_datetime');
    $tad_meeting_place    = Request::getString('tad_meeting_place');
    $tad_meeting_chairman = Request::getString('tad_meeting_chairman');
    $tad_meeting_note     = Request::getString('tad_meeting_note');

    //判斷目前使用者是否有：建立會議
    $create_meeting = Utility::power_chk('create_meeting', $tad_meeting_cate_sn);
    if (!$tad_meeting_adm and !$create_meeting) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    //XOOPS表單安全檢查
    tad_meeting_check_token();

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_meeting') . '` (
        `tad_meeting_title`,
        `tad_meeting_cate_sn`,
        `tad_meeting_datetime`,
        `tad_meeting_place`,
        `tad_meeting_chairman`,
        `tad_meeting_note`
    ) VALUES (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )';
    Utility::query($sql, 'sissss', [$tad_meeting_title, $tad_meeting_cate_sn, $tad_meeting_datetime, $tad_meeting_place, $tad_meeting_chairman, $tad_meeting_note]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $tad_meeting_sn = $xoopsDB->getInsertId();

    return $tad_meeting_sn;
}

//更新tad_meeting某一筆資料
function update_tad_meeting($tad_meeting_sn = '')
{
    global $xoopsDB, $tad_meeting_adm;

    $tad_meeting_sn       = Request::getInt('tad_meeting_sn');
    $tad_meeting_title    = Request::getString('tad_meeting_title');
    $tad_meeting_cate_sn  = Request::getInt('tad_meeting_cate_sn');
    $tad_meeting_datetime = Request::getString('tad_meeting_datetime');
    $tad_meeting_place    = Request::getString('tad_meeting_place');
    $tad_meeting_chairman = Request::getString('tad_meeting_chairman');
    $tad_meeting_note     = Request::getString('tad_meeting_note');

    //以原資料所屬分類與新分類同時判斷建立權限，避免把無權分類的會議移出並改寫
    $DBV = get_tad_meeting($tad_meeting_sn);
    if (empty($DBV)) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }
    $create_meeting     = Utility::power_chk('create_meeting', $DBV['tad_meeting_cate_sn']);
    $create_meeting_new = Utility::power_chk('create_meeting', $tad_meeting_cate_sn);
    if (!$tad_meeting_adm and (!$create_meeting or !$create_meeting_new)) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    //XOOPS表單安全檢查
    tad_meeting_check_token();
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_meeting') . '` SET `tad_meeting_title` = ?, `tad_meeting_cate_sn` = ?, `tad_meeting_datetime` = ?, `tad_meeting_place` = ?, `tad_meeting_chairman` = ?, `tad_meeting_note` = ? WHERE `tad_meeting_sn` = ?';
    Utility::query($sql, 'sissssi', [$tad_meeting_title, $tad_meeting_cate_sn, $tad_meeting_datetime, $tad_meeting_place, $tad_meeting_chairman, $tad_meeting_note, $tad_meeting_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    return $tad_meeting_sn;
}

//刪除tad_meeting某筆資料資料
function delete_tad_meeting($tad_meeting_sn = '')
{
    global $xoopsDB, $tad_meeting_adm;

    $tad_meeting_sn = (int) $tad_meeting_sn;
    if (empty($tad_meeting_sn)) {
        return;
    }
    tad_meeting_check_token();
    $DBV = get_tad_meeting($tad_meeting_sn);
    if (empty($DBV)) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    $create_meeting = Utility::power_chk('create_meeting', $DBV['tad_meeting_cate_sn']);
    if (!$tad_meeting_adm and !$create_meeting) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    $sql    = 'SELECT `tad_meeting_data_sn` FROM `' . $xoopsDB->prefix('tad_meeting_data') . '` WHERE `tad_meeting_sn` = ?';
    $result = Utility::query($sql, 'i', [$tad_meeting_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    while (list($tad_meeting_data_sn) = $xoopsDB->fetchRow($result)) {
        delete_tad_meeting_data($tad_meeting_data_sn, true);
    }

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_meeting') . '` WHERE `tad_meeting_sn` = ?';
    Utility::query($sql, 'i', [$tad_meeting_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
}

//刪除tad_meeting_data某筆資料資料
function delete_tad_meeting_data($tad_meeting_data_sn = '', $internal = false)
{
    global $xoopsDB, $xoopsUser, $tad_meeting_adm;

    $tad_meeting_data_sn = (int) $tad_meeting_data_sn;
    if (empty($tad_meeting_data_sn)) {
        return;
    }
    if (!$internal) {
        tad_meeting_check_token();
    }
    $data = get_tad_meeting_data($tad_meeting_data_sn);
    if (empty($data)) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }
    $DBV = get_tad_meeting($data['tad_meeting_sn']);
    if (empty($DBV)) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    //刪除報告須為管理員或報告擁有者（刪除整個會議時的內部呼叫已驗證會議建立權限）
    $now_uid = is_object($xoopsUser) ? (int) $xoopsUser->uid() : 0;
    if (!$internal and !$tad_meeting_adm and $now_uid !== (int) $data['tad_meeting_data_uid']) {
        redirect_header(tad_meeting_self(), 3, _TAD_PERMISSION_DENIED);
    }

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_meeting_data') . '` WHERE `tad_meeting_data_sn` = ?';
    Utility::query($sql, 'i', [$tad_meeting_data_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    //前面已確認可以刪除整篇報告，其他人上傳的附件也一併刪除
    tad_meeting_files()->item('tad_meeting_data_sn', $tad_meeting_data_sn)->deleteAll(force: true);
}

//以流水號取得某筆tad_meeting_data資料
function get_tad_meeting_data($tad_meeting_data_sn = '')
{
    global $xoopsDB;

    if (empty($tad_meeting_data_sn)) {
        return null;
    }
    $tad_meeting_data_sn = (int) $tad_meeting_data_sn;
    $sql                 = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting_data') . '` WHERE `tad_meeting_data_sn` = ?';
    $result              = Utility::query($sql, 'i', [$tad_meeting_data_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data ?: null;
}

//以流水號取得某筆tad_meeting資料
function get_tad_meeting($tad_meeting_sn = '')
{
    global $xoopsDB;

    if (empty($tad_meeting_sn)) {
        return null;
    }

    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting') . '` WHERE `tad_meeting_sn` = ?';
    $result = Utility::query($sql, 'i', [(int) $tad_meeting_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
    $data   = $xoopsDB->fetchArray($result);

    return $data ?: null;
}

//以流水號取得某筆tad_meeting_cate資料
function get_tad_meeting_cate($tad_meeting_cate_sn = '')
{
    global $xoopsDB;

    if (empty($tad_meeting_cate_sn)) {
        return null;
    }
    $tad_meeting_cate_sn = (int) $tad_meeting_cate_sn;
    $sql                 = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting_cate') . '` WHERE `tad_meeting_cate_sn` = ?';
    $result              = Utility::query($sql, 'i', [$tad_meeting_cate_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data ?: null;
}

//會議內容是否採自動排序（依處室設定順序）
function tad_meeting_is_auto_sort()
{
    global $xoopsModuleConfig;

    return 'tad_meeting_data_sort' !== ($xoopsModuleConfig['orderby'] ?? '');
}

//自動排序且已手動微調的會議：將報告移至同處室最後一筆之後，無同處室則依處室設定順序插入
function tad_meeting_place_data($tad_meeting_sn, $tad_meeting_data_sn)
{
    global $xoopsDB, $xoopsModuleConfig;

    $tad_meeting_sn      = (int) $tad_meeting_sn;
    $tad_meeting_data_sn = (int) $tad_meeting_data_sn;
    $meeting             = get_tad_meeting($tad_meeting_sn);
    if (!tad_meeting_is_auto_sort() || empty($meeting['tad_meeting_manual_sort'])) {
        return;
    }

    //處室順位與 FIELD() 一致，不在設定內的處室為 0
    $units = array_map('trim', explode(';', (string) ($xoopsModuleConfig['meeting_unit'] ?? '')));
    $rank  = static function ($unit) use ($units) {
        $key = array_search((string) $unit, $units, true);

        return false === $key ? 0 : $key + 1;
    };

    $table  = $xoopsDB->prefix('tad_meeting_data');
    $sql    = "SELECT `tad_meeting_data_sn`, `tad_meeting_data_unit` FROM `{$table}` WHERE `tad_meeting_sn` = ? ORDER BY `tad_meeting_data_sort`, `tad_meeting_data_sn`";
    $result = Utility::query($sql, 'i', [$tad_meeting_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
    $rows   = [];
    while (list($sn, $unit) = $xoopsDB->fetchRow($result)) {
        $rows[(int) $sn] = (string) $unit;
    }
    if (!isset($rows[$tad_meeting_data_sn])) {
        return;
    }
    $my_unit = $rows[$tad_meeting_data_sn];
    unset($rows[$tad_meeting_data_sn]);

    $same_pos = $rank_pos = 0;
    $i        = 0;
    foreach ($rows as $unit) {
        $i++;
        if ($unit === $my_unit) {
            $same_pos = $i;
        }
        if ($rank($unit) <= $rank($my_unit)) {
            $rank_pos = $i;
        }
    }
    $order = array_keys($rows);
    array_splice($order, $same_pos ?: $rank_pos, 0, [$tad_meeting_data_sn]);

    $sql = "UPDATE `{$table}` SET `tad_meeting_data_sort` = ? WHERE `tad_meeting_data_sn` = ?";
    foreach ($order as $key => $sn) {
        Utility::query($sql, 'ii', [$key + 1, $sn]) or Utility::web_error($sql, __FILE__, __LINE__);
    }
}

//列出所有tad_meeting_data資料；$mode 為 return 時回傳陣列供匯出使用，附件為名稱與網址（files）
function list_tad_meeting_data($tad_meeting_sn = '', $mode = '')
{
    global $xoopsDB, $xoopsTpl, $xoopsModuleConfig;

    $myts = \MyTextSanitizer::getInstance();

    //匯出檔案內的附件網址要完整，並指向會檢查權限的下載頁
    $attachments = tad_meeting_files()->with(downloadPage: 'return' === $mode ? XOOPS_URL . '/modules/tad_meeting/index.php' : '');

    $meeting_unit_arr = [];
    $meeting_unit     = explode(';', (string) ($xoopsModuleConfig['meeting_unit'] ?? ''));
    foreach ($meeting_unit as $value) {
        $meeting_unit_arr[] = trim($value);
    }

    $tad_meeting_sn = (int) $tad_meeting_sn;
    $meeting        = get_tad_meeting($tad_meeting_sn);
    //自訂排序，或自動排序但已手動微調的會議，皆依排序欄位
    if (!tad_meeting_is_auto_sort() || !empty($meeting['tad_meeting_manual_sort'])) {
        $orderby = '`tad_meeting_data_sort`';
        $params  = [$tad_meeting_sn];
        $types   = 'i';
    } else {
        $unit_marks = implode(',', array_fill(0, count($meeting_unit_arr), '?'));
        $orderby    = "FIELD(`tad_meeting_data_unit`, {$unit_marks}), `tad_meeting_data_sort`";
        $params     = array_merge([$tad_meeting_sn], $meeting_unit_arr);
        $types      = 'i' . str_repeat('s', count($meeting_unit_arr));
    }
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting_data') . "` WHERE `tad_meeting_sn` = ? ORDER BY {$orderby}";
    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i           = 1;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $tad_meeting_data_sn, $tad_meeting_data_unit, $tad_meeting_data_job, $tad_meeting_data_title, $tad_meeting_data_content, $tad_meeting_data_uid, $tad_meeting_data_sort, $tad_meeting_data_date
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //將 uid 編號轉換成使用者姓名（或帳號）
        $uid_name = \XoopsUser::getUnameFromId($tad_meeting_data_uid, 1);
        if (empty($uid_name)) {
            $uid_name = \XoopsUser::getUnameFromId($tad_meeting_data_uid, 0);
        }

        //標題於樣板以 |escape 輸出；內容採純文字跳脫＋換行，網址轉為連結
        $tad_meeting_data_content_html = tad_meeting_content_html($tad_meeting_data_content);

        $all_content[$i]['tad_meeting_data_sn']           = $tad_meeting_data_sn;
        $all_content[$i]['tad_meeting_data_unit']         = $tad_meeting_data_unit;
        $all_content[$i]['tad_meeting_data_job']          = $tad_meeting_data_job;
        $all_content[$i]['tad_meeting_data_title']        = $tad_meeting_data_title;
        $all_content[$i]['tad_meeting_data_content']      = $tad_meeting_data_content;
        $all_content[$i]['tad_meeting_data_content_html'] = $tad_meeting_data_content_html;
        $all_content[$i]['tad_meeting_data_uid']          = $tad_meeting_data_uid;
        $all_content[$i]['tad_meeting_data_uid_name']     = $uid_name;
        $all_content[$i]['tad_meeting_data_sort']         = $tad_meeting_data_sort;
        $all_content[$i]['tad_meeting_data_date']         = $tad_meeting_data_date;
        $all_content[$i]['number2chinese']                = number2chinese($i);

        $attachment = $attachments->item('tad_meeting_data_sn', $tad_meeting_data_sn);
        if ('return' === $mode) {
            $all_content[$i]['files'] = $attachment->links();
        } else {
            $all_content[$i]['list_file'] = $attachment->render('filename', description: true);
        }

        $i++;
    }

    if ('return' === $mode) {
        return $all_content;
    }

    tad_meeting_delete_confirm(
        'delete_tad_meeting_data_func',
        "index.php?op=delete_tad_meeting_data&tad_meeting_sn={$tad_meeting_sn}&tad_meeting_data_sn=",
        'tad_meeting_data_sn'
    );

    $xoopsTpl->assign('sort_token', $GLOBALS['xoopsSecurity']->createToken());
    $xoopsTpl->assign('tad_meeting_data_jquery_ui', Utility::get_jquery(true));
    $xoopsTpl->assign('action', tad_meeting_self());
    $xoopsTpl->assign('all_data_content', $all_content);
}

function number2chinese($num, $type = '')
{
    if (!is_numeric($num)) {
        return '含有非數字非小數點字符！';
    }

    if ('simple' === $type) {
        $mode = false;
        $sim  = true;
    } else {
        $mode = true;
        $sim  = false;
    }

    $char = $sim ? ['０', '一', '二', '三', '四', '五', '六', '七', '八', '九']
    : ['零', '壹', '貳', '叁', '肆', '伍', '陸', '柒', '捌', '玖'];
    $unit = $sim ? ['', '十', '百', '千', '', '萬', '億', '兆']
    : ['', '拾', '佰', '仟', '', '萬', '億', '兆'];
    $retval = $mode ? '' : '';

    //小數部分
    if (mb_strpos((string) $num, '.')) {
        list($num, $dec) = explode('.', $num);
        $dec             = (string) round($dec, 2);
        if ($mode) {
            $dec     = str_pad($dec, 2, '0');
            $retval .= "{$char[$dec['0']]}角{$char[$dec['1']]}分";
        } else {
            for ($i = 0, $c = mb_strlen($dec); $i < $c; $i++) {
                $retval .= $char[$dec[$i]];
            }
        }
    }
    //整數部分
    $str = $mode ? strrev((int) $num) : strrev($num);
    for ($i = 0, $c = mb_strlen($str); $i < $c; $i++) {
        $out[$i] = $char[$str[$i]];
        if ($mode) {
            $out[$i] .= '0' != $str[$i] ? $unit[$i % 4] : '';
            if ($i > 1 and 0 == $str[$i] + $str[$i - 1]) {
                $out[$i] = '';
            }
            if (0 == $i % 4) {
                $out[$i] .= $unit[4 + floor($i / 4)];
            }
        }
    }
    $retval = implode('', array_reverse($out)) . $retval;

    return $retval;
}
