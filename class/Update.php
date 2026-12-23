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

    /**
     * 新增會議的「已手動微調」欄位（自動排序模式使用，可安全重跑）
     * @return bool
     */
    public static function add_manual_sort_column()
    {
        global $xoopsDB;
        $table  = $xoopsDB->prefix('tad_meeting');
        $result = $xoopsDB->queryF("SHOW COLUMNS FROM `{$table}` LIKE 'tad_meeting_manual_sort'");
        if ($result && 0 == $xoopsDB->getRowsNum($result)) {
            return (bool) $xoopsDB->queryF("ALTER TABLE `{$table}` ADD `tad_meeting_manual_sort` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' COMMENT '自動排序時是否已手動微調'");
        }

        return true;
    }

    /**
     * 升級資料表引擎為 InnoDB、字元集為 utf8mb4，對齊關聯欄位型別並補齊查詢索引（可安全重跑）
     * @return bool
     */
    public static function upgrade_schema_and_indexes()
    {
        global $xoopsDB;

        $tables = [
            'tad_meeting',
            'tad_meeting_cate',
            'tad_meeting_data',
            'tad_meeting_files_center',
        ];

        // 1. 轉換引擎為 InnoDB 並統一字元集為 utf8mb4
        foreach ($tables as $base) {
            $table = $xoopsDB->prefix($base);
            $sql   = 'SELECT `ENGINE`, `TABLE_COLLATION`
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?';
            $res   = Utility::query($sql, 's', [$table]);
            if (!$res) {
                continue;
            }
            list($engine, $collation) = $xoopsDB->fetchRow($res) ?: ['', ''];
            if ('' === (string) $engine) {
                continue;
            }
            if ('InnoDB' !== $engine) {
                $xoopsDB->queryF("ALTER TABLE `{$table}` ENGINE=InnoDB");
            }
            if (0 !== strpos((string) $collation, 'utf8mb4_')) {
                $xoopsDB->queryF("ALTER TABLE `{$table}` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            }
        }

        // 2. 擴大外鍵欄位型別與主表一致（僅向下相容擴大，不截斷既有資料）
        $column_upgrades = [
            [
                'table'  => $xoopsDB->prefix('tad_meeting'),
                'column' => 'tad_meeting_cate_sn',
                'from'   => 'tinyint',
                'ddl'    => "MODIFY COLUMN `tad_meeting_cate_sn` SMALLINT(5) UNSIGNED NOT NULL DEFAULT '0' COMMENT '會議類別'",
            ],
            [
                'table'  => $xoopsDB->prefix('tad_meeting_files_center'),
                'column' => 'col_sn',
                'from'   => 'smallint',
                'ddl'    => "MODIFY COLUMN `col_sn` MEDIUMINT(9) UNSIGNED NOT NULL DEFAULT 0 COMMENT '欄位編號'",
            ],
        ];

        foreach ($column_upgrades as $col) {
            $sql = 'SELECT `DATA_TYPE`
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?';
            $res = Utility::query($sql, 'ss', [$col['table'], $col['column']]);
            if (!$res) {
                continue;
            }
            list($data_type) = $xoopsDB->fetchRow($res) ?: [''];
            if (strtolower((string) $data_type) === $col['from']) {
                $xoopsDB->queryF("ALTER TABLE `{$col['table']}` {$col['ddl']}");
            }
        }

        // 3. 補齊常用查詢複合索引（不存在時才建立）
        $indexes = [
            [
                'table' => $xoopsDB->prefix('tad_meeting'),
                'name'  => 'idx_cate_datetime',
                'cols'  => '(`tad_meeting_cate_sn`, `tad_meeting_datetime`)',
            ],
            [
                'table' => $xoopsDB->prefix('tad_meeting'),
                'name'  => 'idx_datetime',
                'cols'  => '(`tad_meeting_datetime`)',
            ],
            [
                'table' => $xoopsDB->prefix('tad_meeting_cate'),
                'name'  => 'idx_parent_sort',
                'cols'  => '(`tad_meeting_cate_parent_sn`, `tad_meeting_cate_sort`)',
            ],
            [
                'table' => $xoopsDB->prefix('tad_meeting_data'),
                'name'  => 'idx_meeting_sort',
                'cols'  => '(`tad_meeting_sn`, `tad_meeting_data_sort`, `tad_meeting_data_date`)',
            ],
            [
                'table' => $xoopsDB->prefix('tad_meeting_data'),
                'name'  => 'idx_uid_date',
                'cols'  => '(`tad_meeting_data_uid`, `tad_meeting_data_date`)',
            ],
        ];

        foreach ($indexes as $idx) {
            $res = $xoopsDB->queryF("SHOW INDEX FROM `{$idx['table']}` WHERE Key_name = '{$idx['name']}'");
            if ($res && 0 === $xoopsDB->getRowsNum($res)) {
                $xoopsDB->queryF("ALTER TABLE `{$idx['table']}` ADD INDEX `{$idx['name']}` {$idx['cols']}");
            }
        }

        return true;
    }
}
