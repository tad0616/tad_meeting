<?php

namespace XoopsModules\Tad_meeting;

use XoopsModules\Tadtools\Utility;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * Class Update
 */
class Update
{
    /**
     * 對 tad_meeting_files_center 做些索引優化
     * @return bool
     */
    public static function add_files_center_index()
    {
        global $xoopsDB;

        $table = $xoopsDB->prefix('tad_meeting_files_center');

        // 1. 檢查欄位長度
        $sql = 'SELECT CHARACTER_MAXIMUM_LENGTH
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = ?
            AND COLUMN_NAME = ?';
        $result       = Utility::query($sql, 'ss', [$table, 'col_name']);
        list($length) = $xoopsDB->fetchRow($result) ?: [0];

        if ($length > 100) {
            $alter = "ALTER TABLE `{$table}`
                CHANGE `col_name` `col_name` VARCHAR(100)
                NOT NULL DEFAULT ''
                COMMENT '欄位名稱' AFTER `files_sn`";
            if (!$xoopsDB->queryF($alter)) {
                return false;
            }
        }

        // 2. 檢查索引是否存在
        $sql    = "SHOW INDEX FROM `{$table}` WHERE Key_name = 'col_name_col_sn'";
        $result = $xoopsDB->queryF($sql);
        if ($xoopsDB->getRowsNum($result) == 0) {
            $alter = "ALTER TABLE `{$table}`
                ADD INDEX `col_name_col_sn` (`col_name`, `col_sn`)";
            if (!$xoopsDB->queryF($alter)) {
                return false;
            }
        }
        return true;
    }

    /**
     * 新增檔案中心(tad_meeting_files_center)所需的欄位
     */
    public static function chk_go_fc_tag()
    {
        global $xoopsDB;
        $table = $xoopsDB->prefix('tad_meeting_files_center');
        //檢查 tad_meeting_files_center 是否有 tag 欄位
        $sql    = "SHOW COLUMNS FROM `{$table}` LIKE 'tag'";
        $result = $xoopsDB->queryF($sql);
        //沒有就新增
        if ($xoopsDB->getRowsNum($result) == 0) {
            $sql = 'ALTER TABLE ' . $table . "
            ADD `upload_date` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '上傳時間',
            ADD `uid` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT 0 COMMENT '上傳者',
            ADD `tag` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '註記'
            ";
            $xoopsDB->queryF($sql);
        }
    }

    /**
     * 將模組層級的權限，轉移至分類層級
     * @return bool
     */
    public static function chk_go_permission()
    {
        global $xoopsDB;
        //檢查有無 tad_meeting 的舊權限
        $sql         = 'SELECT count(*) FROM ' . $xoopsDB->prefix('group_permission') . " where gperm_name='tad_meeting'";
        $result      = $xoopsDB->query($sql);
        list($count) = $xoopsDB->fetchRow($result) ?: [0];
        //沒有舊權限就返回
        if (empty($count)) {
            return false;
        }

        $permission = [
            1 => 'create_meeting',
            2 => 'post_meeting',
            3 => 'view_meeting',
            4 => 'sort_meeting',
        ];

        //找出所有分類
        $cate_sql    = "SELECT `tad_meeting_cate_sn` FROM `" . $xoopsDB->prefix('tad_meeting_cate') . "`";
        $cate_result = $xoopsDB->queryF($cate_sql);
        while (list($tad_meeting_cate_sn) = $xoopsDB->fetchRow($cate_result)) {
            //針對每個權限
            foreach ($permission as $gperm_itemid => $gperm_name) {
                //找出擁有該權限的群組
                $p_sql    = 'SELECT `gperm_groupid`, `gperm_modid` FROM `' . $xoopsDB->prefix('group_permission') . '` WHERE `gperm_name` = ? AND `gperm_itemid` = ?';
                $p_result = Utility::query($p_sql, 'si', ['tad_meeting', (int) $gperm_itemid]);
                while (list($gperm_groupid, $gperm_modid) = $xoopsDB->fetchRow($p_result)) {
                    //寫入新權限
                    $insert_sql = 'INSERT INTO `' . $xoopsDB->prefix('group_permission') . '` (`gperm_groupid`, `gperm_itemid`, `gperm_modid`, `gperm_name`) VALUES (?, ?, ?, ?)';
                    Utility::query($insert_sql, 'iiis', [(int) $gperm_groupid, (int) $tad_meeting_cate_sn, (int) $gperm_modid, $gperm_name]);
                }
            }
        }
        //刪除舊權限
        $del_sql = "DELETE FROM `" . $xoopsDB->prefix('group_permission') . "` where `gperm_name`='tad_meeting'";
        $xoopsDB->queryF($del_sql);
        return true;
    }
}
