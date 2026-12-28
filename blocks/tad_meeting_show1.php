<?php
use XoopsModules\Tadtools\Utility;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
require_once dirname(__DIR__) . '/function.php';

//區塊主函式 (tad_meeting_show1)
function tad_meeting_show1($options)
{
    global $xoopsDB;

    //{$options[0]} : 顯示資料數
    $today      = date('Y-m-d 00:00:00');
    $after_today = !empty($options[1]);

    $limit = empty($options[0]) ? 5 : (int) $options[0];

    //僅顯示有觀看權限分類的會議（管理員全部）
    $view_cate_ids = tad_meeting_perm_cate_ids('view_meeting');
    $where         = [];
    $params        = [];
    $types         = '';
    if (null !== $view_cate_ids) {
        if (empty($view_cate_ids)) {
            return [];
        }
        $where[] = '`tad_meeting_cate_sn` IN (' . implode(',', array_fill(0, count($view_cate_ids), '?')) . ')';
        $params  = array_merge($params, array_map('intval', $view_cate_ids));
        $types .= str_repeat('i', count($view_cate_ids));
    }
    if ($after_today) {
        $where[]  = '`tad_meeting_datetime` >= ?';
        $params[] = $today;
        $types .= 's';
    }
    $where_sql = empty($where) ? '' : ' WHERE ' . implode(' AND ', $where);
    $params[]  = $limit;
    $types .= 'i';
    $sql    = 'SELECT * FROM `' . $xoopsDB->prefix('tad_meeting') . "`{$where_sql} ORDER BY `tad_meeting_datetime` DESC LIMIT 0, ?";
    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

    $block = [];
    $i     = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        $block[$i]         = $all;
        $block[$i]['date'] = substr((string) $all['tad_meeting_datetime'], 0, 10);
        $i++;
    }

    //區塊可能出現在其他模組頁面，獨立載入輕量樣式
    global $xoTheme;
    if (isset($xoTheme) && !empty($block)) {
        $block_css = dirname(__DIR__) . '/css/block.css';
        $xoTheme->addStylesheet('modules/tad_meeting/css/block.css?v=' . (file_exists($block_css) ? filemtime($block_css) : time()));
    }

    return $block;
}

//區塊編輯函式 (tad_meeting_show1_edit)
function tad_meeting_show1_edit($options)
{
    $options0   = isset($options[0]) ? (int) $options[0] : 5;
    $options1   = isset($options[1]) ? (int) $options[1] : 0;
    $options1_1 = 1 === $options1 ? 'checked' : '';
    $options1_0 = 0 === $options1 ? 'checked' : '';

    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label' for='tad_meeting_show1_options0'>" . _MB_TAD_MEETING_SHOW1_OPT0 . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' id='tad_meeting_show1_options0' name='options[0]' value='{$options0}' size='6' style='min-height:44px'>
            </div>
        </li>
        <li class='my-row'>
            <fieldset>
                <legend class='my-label'>" . _MB_TAD_MEETING_SHOW1_OPT1 . "</legend>
                <div class='my-content'>
                    <div class='form-check form-check-inline'>
                        <input class='form-check-input' type='radio' id='tad_meeting_show1_options1_1' name='options[1]' value='1' {$options1_1}>
                        <label class='form-check-label' for='tad_meeting_show1_options1_1'>" . _YES . "</label>
                    </div>
                    <div class='form-check form-check-inline'>
                        <input class='form-check-input' type='radio' id='tad_meeting_show1_options1_0' name='options[1]' value='0' {$options1_0}>
                        <label class='form-check-label' for='tad_meeting_show1_options1_0'>" . _NO . "</label>
                    </div>
                </div>
            </fieldset>
        </li>
    </ol>";

    return $form;
}
