<?php
use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_meeting_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op                  = Request::getString('op');
$tad_meeting_sn      = Request::getInt('tad_meeting_sn');
$tad_meeting_cate_sn = Request::getInt('tad_meeting_cate_sn');
$tad_meeting_data_sn = Request::getInt('tad_meeting_data_sn');
$files_sn            = Request::getInt('files_sn');

switch ($op) {

    case 'tad_meeting_form':
        tad_meeting_form($tad_meeting_sn);
        break;

    //新增資料
    case 'insert_tad_meeting':
        $tad_meeting_sn = insert_tad_meeting();
        header("location: index.php?tad_meeting_sn={$tad_meeting_sn}");
        exit;

    //更新資料
    case 'update_tad_meeting':
        update_tad_meeting($tad_meeting_sn);
        header("location: index.php?tad_meeting_sn={$tad_meeting_sn}");
        exit;

    case 'delete_tad_meeting':
        delete_tad_meeting($tad_meeting_sn);
        header("location: index.php");
        exit;

    //新增報告資料
    case 'insert_tad_meeting_data':
        $tad_meeting_data_sn = insert_tad_meeting_data();
        header("location: index.php?tad_meeting_sn={$tad_meeting_sn}");
        exit;

    //更新報告資料
    case 'update_tad_meeting_data':
        update_tad_meeting_data($tad_meeting_data_sn);
        header("location: index.php?tad_meeting_sn={$tad_meeting_sn}");
        exit;

    //報告表單
    case 'tad_meeting_data_form':
        tad_meeting_data_form($tad_meeting_sn, $tad_meeting_data_sn);
        break;

    //刪除報告
    case 'delete_tad_meeting_data':
        delete_tad_meeting_data($tad_meeting_data_sn);
        header("location: index.php?tad_meeting_sn={$tad_meeting_sn}");
        exit;

    //恢復自動排序
    case 'reset_tad_meeting_sort':
        reset_tad_meeting_sort($tad_meeting_sn);
        header("location: index.php?tad_meeting_sn={$tad_meeting_sn}");
        exit;

    //下載檔案
    case 'tufdl':
        //下載前由檔案反查報告與會議分類，檢查觀看權限
        $sql    = 'SELECT `col_sn` FROM `' . $xoopsDB->prefix('tad_meeting_files_center') . '` WHERE `files_sn` = ? AND `col_name` = ?';
        $result = Utility::query($sql, 'is', [$files_sn, 'tad_meeting_data_sn']) or Utility::web_error($sql, __FILE__, __LINE__);
        list($tad_meeting_data_sn) = $xoopsDB->fetchRow($result) ?: [0];
        $data    = $tad_meeting_data_sn ? get_tad_meeting_data($tad_meeting_data_sn) : null;
        $meeting = !empty($data) ? get_tad_meeting($data['tad_meeting_sn']) : null;
        if (empty($meeting) || !Utility::power_chk('view_meeting', $meeting['tad_meeting_cate_sn'])) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $TadUpFiles = new TadUpFiles('tad_meeting');
        $TadUpFiles->add_file_counter($files_sn, false);
        exit;

    default:
        if (empty($tad_meeting_sn)) {
            list_tad_meeting();
            $op = 'list_tad_meeting';
        } else {
            show_one_tad_meeting($tad_meeting_sn, $tad_meeting_data_sn);
            $op = 'show_one_tad_meeting';
        }
        break;

}

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('tad_meeting_adm', $tad_meeting_adm);
$module_css_ver = file_exists(__DIR__ . '/css/module.css') ? filemtime(__DIR__ . '/css/module.css') : time();
$xoTheme->addStylesheet('modules/tad_meeting/css/module.css?v=' . $module_css_ver);
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------功能函數區--------------*/

//以流水號秀出某筆tad_meeting資料內容
function show_one_tad_meeting($tad_meeting_sn = '', $tad_meeting_data_sn = '')
{
    global $xoopsTpl, $xoopsUser, $xoopsModuleConfig, $tad_meeting_adm;
    $xoopsTpl->assign('tad_meeting_sn', $tad_meeting_sn);
    $xoopsTpl->assign('tad_meeting_data_sn', $tad_meeting_data_sn);
    $xoopsTpl->assign('file_title', ($xoopsModuleConfig['file_title'] ?? ''));

    $all = get_tad_meeting($tad_meeting_sn);
    if (empty($all)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    //以下會產生這些變數： $tad_meeting_sn, $tad_meeting_title, $tad_meeting_cate_sn, $tad_meeting_datetime, $tad_meeting_place, $tad_meeting_chairman, $tad_meeting_note
    foreach ($all as $k => $v) {
        $$k = $v;
    }

    //自動排序的會議可再手動微調，提示文字依目前狀態顯示
    $auto_sort   = tad_meeting_is_auto_sort();
    $manual_sort = $auto_sort && !empty($all['tad_meeting_manual_sort']);
    if ($manual_sort) {
        $orderby = _MD_TADMEETIN_ORDERBY_ADJUSTED;
    } else {
        $orderby = $auto_sort ? _MD_TADMEETIN_ORDERBY_OPT1 : _MD_TADMEETIN_ORDERBY_OPT2;
    }
    $xoopsTpl->assign('orderby', $orderby);
    $xoopsTpl->assign('auto_sort', $auto_sort);
    $xoopsTpl->assign('manual_sort', $manual_sort);

    //判斷目前使用者是否有：觀看會議內容
    $view_meeting = Utility::power_chk('view_meeting', $tad_meeting_cate_sn);
    $xoopsTpl->assign('view_meeting', $view_meeting);
    if (!$view_meeting) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    list_tad_meeting_data($tad_meeting_sn);

    //判斷目前使用者是否有：建立會議
    $create_meeting = Utility::power_chk('create_meeting', $tad_meeting_cate_sn);
    $xoopsTpl->assign('create_meeting', $create_meeting);

    //判斷目前使用者是否有：填寫會議內容
    $post_meeting = Utility::power_chk('post_meeting', $tad_meeting_cate_sn);
    $xoopsTpl->assign('post_meeting', $post_meeting);

    if ($post_meeting) {
        tad_meeting_data_form($tad_meeting_sn, $tad_meeting_data_sn);
    }

    //判斷目前使用者是否有：排序會議內容
    $sort_meeting = Utility::power_chk('sort_meeting', $tad_meeting_cate_sn);
    $xoopsTpl->assign('sort_meeting', $sort_meeting);

    if (empty($tad_meeting_sn)) {
        return;
    }
    $tad_meeting_sn = (int) $tad_meeting_sn;

    $now_uid = is_object($xoopsUser) ? $xoopsUser->uid() : 0;
    $xoopsTpl->assign('now_uid', $now_uid);

    $myts = \MyTextSanitizer::getInstance();

    //取得分類資料(tad_meeting_cate)
    $tad_meeting_cate_arr = get_tad_meeting_cate($tad_meeting_cate_sn);

    //標題等欄位於樣板以 |escape 輸出；備註採純文字跳脫＋換行
    $tad_meeting_note_html = nl2br(htmlspecialchars((string) $tad_meeting_note, ENT_QUOTES, 'UTF-8'));

    $xoopsTpl->assign('tad_meeting_title', $tad_meeting_title);
    $xoopsTpl->assign('tad_meeting_cate_sn', $tad_meeting_cate_sn);
    $xoopsTpl->assign('tad_meeting_cate_sn_title', $tad_meeting_cate_arr['tad_meeting_cate_title'] ?? '');
    $xoopsTpl->assign('tad_meeting_datetime', $tad_meeting_datetime);
    $xoopsTpl->assign('tad_meeting_place', $tad_meeting_place);
    $xoopsTpl->assign('tad_meeting_chairman', $tad_meeting_chairman);
    $xoopsTpl->assign('tad_meeting_note', $tad_meeting_note_html);

    if ($tad_meeting_adm or $create_meeting) {
        tad_meeting_delete_confirm('delete_tad_meeting_func', 'index.php?op=delete_tad_meeting&tad_meeting_sn=', 'tad_meeting_sn');
    }

    $xoopsTpl->assign('action', 'index.php');
}

//列出所有tad_meeting資料
function list_tad_meeting()
{
    global $xoopsDB, $xoopsTpl;

    $myts = \MyTextSanitizer::getInstance();

    //僅列出有觀看權限分類的會議（管理員全部）
    $view_cate_ids = tad_meeting_perm_cate_ids('view_meeting');
    if (null === $view_cate_ids) {
        $where = '';
    } elseif (empty($view_cate_ids)) {
        $where = ' WHERE 1 = 0';
    } else {
        $where = ' WHERE `tad_meeting_cate_sn` IN (' . implode(',', array_map('intval', $view_cate_ids)) . ')';
    }
    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting') . "`{$where} ORDER BY tad_meeting_datetime DESC";

    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得分類所有資料陣列
    $tad_meeting_cate_arr = get_tad_meeting_cate_all();
    $all_content    = [];
    $i              = 0;
    $create_cate_ids = tad_meeting_perm_cate_ids('create_meeting');
    $create_meeting  = null === $create_cate_ids || !empty($create_cate_ids);
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $tad_meeting_sn, $tad_meeting_title, $tad_meeting_cate_sn, $tad_meeting_datetime, $tad_meeting_place, $tad_meeting_chairman, $tad_meeting_note
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //標題等欄位於樣板以 |escape 輸出；備註採純文字跳脫＋換行
        $tad_meeting_note = nl2br(htmlspecialchars((string) $tad_meeting_note, ENT_QUOTES, 'UTF-8'));

        $all_content[$i]['tad_meeting_sn']         = $tad_meeting_sn;
        $all_content[$i]['tad_meeting_title']      = $tad_meeting_title;
        $all_content[$i]['tad_meeting_cate_sn']    = $tad_meeting_cate_sn;
        $all_content[$i]['tad_meeting_cate_title'] = $tad_meeting_cate_arr[$tad_meeting_cate_sn]['tad_meeting_cate_title'] ?? '';
        $all_content[$i]['tad_meeting_datetime']   = $tad_meeting_datetime;
        $all_content[$i]['tad_meeting_place']      = $tad_meeting_place;
        $all_content[$i]['tad_meeting_chairman']   = $tad_meeting_chairman;
        $all_content[$i]['tad_meeting_note']       = $tad_meeting_note;
        $i++;
    }

    //刪除確認的JS
    tad_meeting_delete_confirm(
        'delete_tad_meeting_func',
        'index.php?op=delete_tad_meeting&tad_meeting_sn=',
        'tad_meeting_sn'
    );

    BootstrapTable::render(false, false, true);

    $xoopsTpl->assign('bar', '');
    $xoopsTpl->assign('action', 'index.php');
    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('meeting_count', count($all_content));
    $xoopsTpl->assign('create_meeting', $create_meeting);
}

//取得tad_meeting_cate所有資料陣列
function get_tad_meeting_cate_all()
{
    global $xoopsDB;
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting_cate') . '`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $data_arr = [];
    while (false !== ($data = $xoopsDB->fetchArray($result))) {
        $tad_meeting_cate_sn            = $data['tad_meeting_cate_sn'];
        $data_arr[$tad_meeting_cate_sn] = $data;
    }

    return $data_arr;
}

//tad_meeting_data編輯表單
function tad_meeting_data_form($tad_meeting_sn = '', $tad_meeting_data_sn = '')
{
    global $xoopsDB, $xoopsTpl, $xoopsUser, $xoopsModuleConfig, $tad_meeting_adm;

    //抓取預設值
    if (!empty($tad_meeting_data_sn)) {
        $DBV = get_tad_meeting_data($tad_meeting_data_sn);
        if (empty($DBV)) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
        $meeting = get_tad_meeting($DBV['tad_meeting_sn']);
        //修改既有報告須為管理員或報告擁有者
        $now_uid = is_object($xoopsUser) ? (int) $xoopsUser->uid() : 0;
        if (!$tad_meeting_adm and $now_uid !== (int) $DBV['tad_meeting_data_uid']) {
            redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
        }
    } else {
        $DBV     = [];
        $meeting = get_tad_meeting($tad_meeting_sn);
    }
    if (empty($meeting)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $post_meeting = Utility::power_chk('post_meeting', $meeting['tad_meeting_cate_sn']);
    if (!$tad_meeting_adm and !$post_meeting) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    //預設值設定

    //設定 tad_meeting_data_sn 欄位的預設值
    $tad_meeting_data_sn = !isset($DBV['tad_meeting_data_sn']) ? $tad_meeting_data_sn : $DBV['tad_meeting_data_sn'];
    $xoopsTpl->assign('tad_meeting_data_sn', $tad_meeting_data_sn);
    //設定 tad_meeting_sn 欄位的預設值
    $tad_meeting_sn = !isset($DBV['tad_meeting_sn']) ? $tad_meeting_sn : $DBV['tad_meeting_sn'];
    //設定 tad_meeting_data_unit 欄位的預設值
    $tad_meeting_data_unit = !isset($DBV['tad_meeting_data_unit']) ? '' : $DBV['tad_meeting_data_unit'];
    $xoopsTpl->assign('tad_meeting_data_unit', $tad_meeting_data_unit);
    //設定 tad_meeting_data_job 欄位的預設值
    $tad_meeting_data_job = !isset($DBV['tad_meeting_data_job']) ? '' : $DBV['tad_meeting_data_job'];
    $xoopsTpl->assign('tad_meeting_data_job', $tad_meeting_data_job);
    //設定 tad_meeting_data_title 欄位的預設值
    $tad_meeting_data_title = !isset($DBV['tad_meeting_data_title']) ? '' : $DBV['tad_meeting_data_title'];
    $xoopsTpl->assign('tad_meeting_data_title', $tad_meeting_data_title);
    //設定 tad_meeting_data_content 欄位的預設值
    $tad_meeting_data_content = !isset($DBV['tad_meeting_data_content']) ? '' : $DBV['tad_meeting_data_content'];
    $xoopsTpl->assign('tad_meeting_data_content', $tad_meeting_data_content);
    //設定 tad_meeting_data_uid 欄位的預設值
    $user_uid             = $xoopsUser ? $xoopsUser->uid() : '';
    $tad_meeting_data_uid = !isset($DBV['tad_meeting_data_uid']) ? $user_uid : $DBV['tad_meeting_data_uid'];
    $xoopsTpl->assign('tad_meeting_data_uid', $tad_meeting_data_uid);
    //設定 tad_meeting_data_sort 欄位的預設值
    $tad_meeting_data_sort = !isset($DBV['tad_meeting_data_sort']) ? tad_meeting_data_max_sort() : $DBV['tad_meeting_data_sort'];
    $xoopsTpl->assign('tad_meeting_data_sort', $tad_meeting_data_sort);
    //設定 tad_meeting_data_date 欄位的預設值
    $tad_meeting_data_date = !isset($DBV['tad_meeting_data_date']) ? date('Y-m-d H:i:s') : $DBV['tad_meeting_data_date'];
    $xoopsTpl->assign('tad_meeting_data_date', $tad_meeting_data_date);

    $op = empty($tad_meeting_data_sn) ? 'insert_tad_meeting_data' : 'update_tad_meeting_data';
    //$op = "replace_tad_meeting_data";

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    $TadUpFiles = new TadUpFiles('tad_meeting');
    $TadUpFiles->set_col('tad_meeting_data_sn', $tad_meeting_data_sn);
    $up_tad_meeting_data_sn_form = $TadUpFiles->upform('list', 'up_tad_meeting_data_sn', '');
    $xoopsTpl->assign('up_tad_meeting_data_sn_form', $up_tad_meeting_data_sn_form);

    //加入Token安全機制
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
    $token      = new \XoopsFormHiddenToken();
    $token_form = $token->render();
    $xoopsTpl->assign('token_form', $token_form);
    $xoopsTpl->assign('action', 'index.php');
    $xoopsTpl->assign('next_op', $op);

    $meeting_unit_arr = [];
    $meeting_unit     = explode(';', (string) ($xoopsModuleConfig['meeting_unit'] ?? ''));
    foreach ($meeting_unit as $value) {
        $meeting_unit_arr[] = trim($value);
    }

    $xoopsTpl->assign('meeting_unit', $meeting_unit_arr);

    $meeting_job_arr = [];
    $meeting_job     = explode(';', (string) ($xoopsModuleConfig['meeting_job'] ?? ''));
    foreach ($meeting_job as $value) {
        $meeting_job_arr[] = trim($value);
    }
    $xoopsTpl->assign('meeting_job', $meeting_job_arr);
}

//清除手動微調，恢復依處室設定順序自動排序
function reset_tad_meeting_sort($tad_meeting_sn)
{
    global $xoopsDB;

    $meeting = get_tad_meeting($tad_meeting_sn);
    if (empty($meeting) || !Utility::power_chk('sort_meeting', $meeting['tad_meeting_cate_sn'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    //XOOPS表單安全檢查
    tad_meeting_check_token('index.php');

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_meeting') . '` SET `tad_meeting_manual_sort` = 0 WHERE `tad_meeting_sn` = ?';
    Utility::query($sql, 'i', [(int) $tad_meeting_sn]) or Utility::web_error($sql, __FILE__, __LINE__);
}

//自動取得tad_meeting_data的最新排序
function tad_meeting_data_max_sort()
{
    global $xoopsDB;
    $sql    = 'SELECT MAX(`tad_meeting_data_sort`) FROM `' . $xoopsDB->prefix('tad_meeting_data') . '`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    list($sort) = $xoopsDB->fetchRow($result);

    return ++$sort;
}

//新增資料到tad_meeting_data中
function insert_tad_meeting_data()
{
    global $xoopsDB, $xoopsUser, $tad_meeting_adm;

    $tad_meeting_sn = Request::getInt('tad_meeting_sn');
    $meeting        = get_tad_meeting($tad_meeting_sn);
    if (empty($meeting)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $post_meeting = Utility::power_chk('post_meeting', $meeting['tad_meeting_cate_sn']);
    if (!$tad_meeting_adm and !$post_meeting) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    //XOOPS表單安全檢查
    tad_meeting_check_token('index.php');
    $tad_meeting_data_unit    = Request::getString('tad_meeting_data_unit');
    $tad_meeting_data_job     = Request::getString('tad_meeting_data_job');
    $tad_meeting_data_title   = Request::getString('tad_meeting_data_title');
    $tad_meeting_data_content = Request::getString('tad_meeting_data_content');

    //報告者一律取目前登入者，不接受請求帶入的 uid
    $tad_meeting_data_uid = is_object($xoopsUser) ? (int) $xoopsUser->uid() : 0;

    $tad_meeting_data_sort = Request::getInt('tad_meeting_data_sort');
    $tad_meeting_data_date = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));

    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_meeting_data') . '` (
        `tad_meeting_sn`,
        `tad_meeting_data_unit`,
        `tad_meeting_data_job`,
        `tad_meeting_data_title`,
        `tad_meeting_data_content`,
        `tad_meeting_data_uid`,
        `tad_meeting_data_sort`,
        `tad_meeting_data_date`
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?
    )';
    Utility::query($sql, 'issssiis', [
        $tad_meeting_sn,
        $tad_meeting_data_unit,
        $tad_meeting_data_job,
        $tad_meeting_data_title,
        $tad_meeting_data_content,
        $tad_meeting_data_uid,
        $tad_meeting_data_sort,
        $tad_meeting_data_date,
    ]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $tad_meeting_data_sn = $xoopsDB->getInsertId();
    tad_meeting_place_data($tad_meeting_sn, $tad_meeting_data_sn);

    $TadUpFiles = new TadUpFiles('tad_meeting');
    $TadUpFiles->set_col('tad_meeting_data_sn', $tad_meeting_data_sn);
    $TadUpFiles->upload_file('up_tad_meeting_data_sn', '', '', '', '', true, false);

    return $tad_meeting_data_sn;
}

//更新tad_meeting_data某一筆資料
function update_tad_meeting_data($tad_meeting_data_sn = '')
{
    global $xoopsDB, $xoopsUser, $tad_meeting_adm;

    //以原報告所屬會議的分類與擁有者判斷權限，不信任請求帶入的會議編號
    $DBV = get_tad_meeting_data($tad_meeting_data_sn);
    if (empty($DBV)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }
    $meeting = get_tad_meeting($DBV['tad_meeting_sn']);
    if (empty($meeting)) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    $post_meeting = Utility::power_chk('post_meeting', $meeting['tad_meeting_cate_sn']);
    $now_uid      = is_object($xoopsUser) ? (int) $xoopsUser->uid() : 0;
    if (!$tad_meeting_adm and (!$post_meeting or $now_uid !== (int) $DBV['tad_meeting_data_uid'])) {
        redirect_header('index.php', 3, _TAD_PERMISSION_DENIED);
    }

    //XOOPS表單安全檢查
    tad_meeting_check_token('index.php');

    $tad_meeting_data_unit    = Request::getString('tad_meeting_data_unit');
    $tad_meeting_data_job     = Request::getString('tad_meeting_data_job');
    $tad_meeting_data_title   = Request::getString('tad_meeting_data_title');
    $tad_meeting_data_content = Request::getString('tad_meeting_data_content');
    //更新時保留原報告者，不接受請求帶入的 uid
    $tad_meeting_data_uid = (int) $DBV['tad_meeting_data_uid'];
    //保留資料庫中的排序，避免表單舊值蓋掉剛調整的順序
    $tad_meeting_data_sort = (int) $DBV['tad_meeting_data_sort'];
    $tad_meeting_data_date = date('Y-m-d H:i:s', xoops_getUserTimestamp(time()));

    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_meeting_data') . '` SET
    `tad_meeting_data_unit` = ?,
    `tad_meeting_data_job` = ?,
    `tad_meeting_data_title` = ?,
    `tad_meeting_data_content` = ?,
    `tad_meeting_data_uid` = ?,
    `tad_meeting_data_sort` = ?,
    `tad_meeting_data_date` = ?
    WHERE `tad_meeting_data_sn` = ?';
    Utility::query($sql, 'ssssiisi', [
        $tad_meeting_data_unit,
        $tad_meeting_data_job,
        $tad_meeting_data_title,
        $tad_meeting_data_content,
        $tad_meeting_data_uid,
        $tad_meeting_data_sort,
        $tad_meeting_data_date,
        $tad_meeting_data_sn,
    ]) or Utility::web_error($sql, __FILE__, __LINE__);

    //變更處室時，移至新處室的位置
    if ($tad_meeting_data_unit !== (string) $DBV['tad_meeting_data_unit']) {
        tad_meeting_place_data($DBV['tad_meeting_sn'], $tad_meeting_data_sn);
    }

    $TadUpFiles = new TadUpFiles('tad_meeting');
    $TadUpFiles->set_col('tad_meeting_data_sn', $tad_meeting_data_sn);
    $TadUpFiles->upload_file('up_tad_meeting_data_sn', '', '', '', '', true, false);

    return $tad_meeting_data_sn;
}
