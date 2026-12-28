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

//會議系統搜尋程式
function tad_meeting_search($queryarray, $andor, $limit, $offset, $userid)
{
    global $xoopsDB;

    //僅搜尋有觀看權限分類的會議報告（管理員全部）
    $view_cate_ids = tad_meeting_perm_cate_ids('view_meeting');
    if (null !== $view_cate_ids && empty($view_cate_ids)) {
        return [];
    }

    $andor  = 'OR' === strtoupper((string) $andor) ? 'OR' : 'AND';
    $limit  = max(0, (int) $limit);
    $offset = max(0, (int) $offset);
    $userid = (int) $userid;

    $sql    = 'SELECT a.`tad_meeting_sn`, a.`tad_meeting_data_sn`, a.`tad_meeting_data_title`, a.`tad_meeting_data_date`, a.`tad_meeting_data_uid` FROM `' . $xoopsDB->prefix('tad_meeting_data') . '` AS a JOIN `' . $xoopsDB->prefix('tad_meeting') . '` AS b ON a.`tad_meeting_sn` = b.`tad_meeting_sn` WHERE 1';
    $params = [];
    $types  = '';
    if (null !== $view_cate_ids) {
        $sql .= ' AND b.`tad_meeting_cate_sn` IN (' . implode(',', array_fill(0, count($view_cate_ids), '?')) . ')';
        $params = array_merge($params, array_map('intval', $view_cate_ids));
        $types .= str_repeat('i', count($view_cate_ids));
    }
    if (0 != $userid) {
        $sql .= ' AND a.`tad_meeting_data_uid` = ?';
        $params[] = $userid;
        $types .= 'i';
    }
    if (is_array($queryarray) && $count = count($queryarray)) {
        $groups = [];
        foreach ($queryarray as $keyword) {
            //跳脫 LIKE 萬用字元後以參數綁定
            $keyword  = addcslashes((string) $keyword, '\\%_');
            $groups[] = "(a.`tad_meeting_data_title` LIKE ? ESCAPE '\\\\' OR a.`tad_meeting_data_content` LIKE ? ESCAPE '\\\\' OR a.`tad_meeting_data_unit` LIKE ? ESCAPE '\\\\')";
            $like     = '%' . $keyword . '%';
            $params   = array_merge($params, [$like, $like, $like]);
            $types .= 'sss';
        }
        $sql .= ' AND (' . implode(" {$andor} ", $groups) . ')';
    }
    $sql .= ' ORDER BY a.`tad_meeting_data_date` DESC LIMIT ? OFFSET ?';
    $params[] = $limit;
    $params[] = $offset;
    $types .= 'ii';
    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);
    $ret    = [];
    $i      = 0;
    while (false !== ($myrow = $xoopsDB->fetchArray($result))) {
        $tad_meeting_sn         = htmlspecialchars($myrow['tad_meeting_sn'], ENT_QUOTES, 'UTF-8');
        $tad_meeting_data_title = htmlspecialchars($myrow['tad_meeting_data_title'], ENT_QUOTES, 'UTF-8');
        $tad_meeting_data_uid   = htmlspecialchars($myrow['tad_meeting_data_uid'], ENT_QUOTES, 'UTF-8');
        $ret[$i]['image']       = 'images/layout_sidebar.png';
        $ret[$i]['link']        = 'index.php?tad_meeting_sn=' . $tad_meeting_sn;
        $ret[$i]['title']       = $tad_meeting_data_title;
        $ret[$i]['time']        = strtotime($myrow['tad_meeting_data_date']);
        $ret[$i]['uid']         = $tad_meeting_data_uid;
        $i++;
    }

    return $ret;
}
