# tad_meeting 開發指引

## 模組概述

- 用途：會議系統（tad_meeting 3.2）——依分類管理會議、會議報告（處室／職務／標題／內容／附檔）、分類層級權限（觀看／建立／填寫／排序）、會議列表區塊、站內搜尋，以及會議紀錄 PDF／Word 下載。依賴 tadtools 4.1.3 以上（Utility、TadFiles、SweetAlert2、FormValidator、Ztree、CategoryHelper、EasyResponsiveTabs、TCPDF、PHPWord）。
- 重要入口與目錄：
  - 前台：`index.php`（會議列表／單筆／會議與報告新增、修改、刪除、附檔下載 `op=tufdl`）、`function.php`（會議表單與 CRUD、報告列表）、`pdf.php`、`word.php`、`tad_meeting_data_save_sort.php`（報告排序 AJAX）
  - 後台：`admin/main.php`（分類樹、分類與會議 CRUD、分類權限）、`admin/power.php`（群組權限）、`admin/tad_meeting_cate_save_sort.php`、`admin/tad_meeting_cate_save_drag.php`（分類排序／拖曳 AJAX）
  - 其他：`blocks/tad_meeting_show1.php`、`include/tad_meeting_search.php`、`include/onInstall.php`／`onUpdate.php`／`onUninstall.php`、`class/Update.php`、`sql/mysql.sql`（`tad_meeting`、`tad_meeting_cate`、`tad_meeting_data`、`tad_meeting_files_center` 四表）、`templates/`、`language/tchinese_utf8` 與 `language/english`

## 上層 XOOPS 開發指引

- 網站層共用規範：模組安裝於網站 `modules/tad_meeting/` 時為 `../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組版本、偏好設定、區塊、搜尋宣告 | `xoops_version.php` |
| 資料表結構與升級 | `sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php` |
| 分類權限（view/create/post/sort_meeting） | `function.php`、`admin/main.php`、`admin/power.php`，並核對 tadtools `Utility::power_chk()`／`save_perm()` 實際原始碼 |
| 附檔上傳／下載 | `function.php` 的 `tad_meeting_files()`、`modules/tadtools/docs/TadFiles.md` |
| 既有修補狀態 | `MODULE-CHECK.md`（若存在，先讀問題清單與最近一筆紀錄） |

## 編碼慣例

- 權限以分類為單位：`view_meeting`／`create_meeting`／`post_meeting`／`sort_meeting`；列表／區塊／搜尋／表單選項以 `tad_meeting_perm_cate_ids()` 過濾（管理員回傳 `null` 表示全部）；修改或刪除既有資料須以原資料所屬分類（更新會議須同時檢查原／新分類 `create_meeting`，報告須檢查擁有者）判斷，不可只看請求帶入的分類編號。
- 狀態變更與刪除統一以 `tad_meeting_check_token()` 要求 POST＋XOOPS Token，刪除確認用 `tad_meeting_delete_confirm()`（`SweetAlert2` POST）；排序／拖曳 AJAX 亦須驗 POST＋Token（`check(false)` 允許連續排序）。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 邊界

- 產生的 PDF／Word 檔寫入 `uploads/tad_meeting/tmp/`；檔名須經 `tad_meeting_safe_filename()` 清理路徑字元並以 `rawurlencode()` 轉址，亦須留意 tmp 目錄公開存取問題。
- 不修改 tadtools 或 XOOPS 核心；共用功能先查 tadtools 是否已有。

## 驗證

- 在 XOOPS 2.7.4 測試站實測前台列表／單筆、會議與報告 CRUD、分類權限、排序 AJAX、附檔上傳下載、PDF／Word 下載、區塊與搜尋；未實測項目如實標註，不得只以 lint 宣稱通過。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
