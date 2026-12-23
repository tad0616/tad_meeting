# XOOPS 模組修補追蹤（歷史歸檔）

### 2026-12-10 16:25 Asia/Taipei｜精簡

- 移動已結案項目至「已結案摘要」（10 筆）：MC-001、MC-002、MC-006、MC-008、MC-009、MC-010、MC-011、MC-012、MC-015、MC-016。
- 保留未結案項目於「目前問題清單」（6 筆）：MC-003、MC-004、MC-005、MC-007、MC-013、MC-014。
- 移出較舊稽核紀錄至 `MODULE-CHECK-archive.md`（1 筆）：`2026-12-10 15:20 Asia/Taipei｜首次靜態檢查（全模組）`。

### 2026-12-10 16:18 Asia/Taipei｜依使用者確認修正 MC-008、MC-010、MC-014、MC-015 並實測

- 檢查範圍：`pdf.php`、`word.php`、`xoops_version.php`、`README`、`index.php`、`function.php`、`sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php`；全模組 34 支 PHP 檔 PHP 8.3／8.4／8.5 lint 及 XOOPS 2.7.4 測試站模組更新與功能實測。
- 新發現：無。
- 已修正：MC-008（`pdf.php`／`word.php` 改直接串流下載不落地）、MC-010（`xoops_version.php` 升版 `3.3.0-Stable`、`min_php=8.3`、`min_xoops=2.5.11`、改用 `XOOPS_VERSION`＋`version_compare()`，`README` 開立 `3.3 (尚未釋出)`）、MC-014（`sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php` 升級 InnoDB／`utf8mb4`／外鍵欄位型別／5 個索引）、MC-015（`index.php`、`function.php` 備註與報告內容改 `nl2br(htmlspecialchars(...))`）。
- 已驗證：
  - PHP 8.3.36／8.4.27／8.5.12 全模組 34/34 檔 `php -l` 通過。
  - **結案（已修正且已驗證）**：MC-008（`pdf.php`／`word.php` 直接串流回 200、`attachment`、`%PDF`/`PK` 且檔名已清理、不轉址至 tmp）、MC-010（XOOPS 2.7.4 模組更新至 `3.3.0-Stable` 成功無錯誤）、MC-015（輸入 HTML／`<script>` 未觸發 XSS 且頁面無錯誤）。
  - **部分實測（已修正但未驗證）**：MC-014（`onUpdate.php` 於測試站執行模組更新無錯誤，但因 `mysql.cnf` 不存在尚未跑 `SHOW INDEX`/`EXPLAIN` 實證）。測試資料已清理完畢。
- 重新開啟：無。
- 未執行的驗證與原因：`mysql.cnf` 缺失略過 MySQL `SHOW INDEX`／`EXPLAIN`；一般會員跨分類與非擁有者權限（MC-003／MC-004／MC-005）待另建一般會員帳號補測。
- 建議接手順序：1. 若要驗證資料庫索引執行計畫，補上 `mysql.cnf` 並執行 `SHOW INDEX`／`EXPLAIN`；2. 建立一般會員帳號補測 MC-003／MC-004／MC-005；3. 若要更新 `AGENTS.md` 邊界說明（PDF／Word 已改不落地串流下載），可再同步調整。README 已更新：新增 `tad_meeting 3.3 (尚未釋出)`。

### 2026-12-10 16:12 Asia/Taipei｜本機 PHP lint 與 XOOPS 2.7.4 測試站實測驗證

- 檢查範圍：全模組 34 支 PHP 檔語法檢查（PHP 8.3.36／8.4.27／8.5.12）、本機 `tadtools 4.1.2-Stable` 核對、本機 XOOPS 2.7.4 測試站前後台與 API 實測（`index.php`、`admin/main.php`、`admin/power.php`、`pdf.php`、`word.php`、3 支排序／拖曳 AJAX、站內搜尋）。
- 新發現：於 MC-008 實測中發現 `function.php` 的 `tad_meeting_safe_filename()` 原正規表示式 `'/[\\\/...'` 導致 PCRE 分隔符提前結束，回傳 `null` 使所有匯出檔名退回預設 `meeting`。
- 已修正：`function.php` 的 `tad_meeting_safe_filename()` 改用 `#` 分隔符（`#[\\\\/:*?"<>|\x00-\x1F]#u`）並補 `(string)` 轉型，通過 PHP 8.3／8.4／8.5 lint 與 4 組檔名清理案例實測。
- 已驗證：
  - **結案（已修正且已驗證）**：MC-001（GET 刪除不生效、SweetAlert2 POST＋Token 刪除會議與分類成功）、MC-002（127.0.0.1 本機未繞過 Token）、MC-006（標題 XSS 未觸發、Ztree JSON 渲染正常）、MC-009（確認站台 `tadtools 4.1.2-Stable` 具白／黑名單預設並實測上傳 `test-attach.txt` 成功）、MC-011（PHP 8.3／8.4／8.5 34/34 檔 lint 通過且測試站實測無錯誤）、MC-012（前後台無模組舊版 BS class、Smarty 渲染無錯誤）、MC-016（帶 `uid=1` 搜尋無 SQL 錯誤、刪除分類與 `admin/power.php` 正常）。
  - **部分實測（仍維持已修正但未驗證）**：MC-003（3 支 AJAX 不帶 Token 皆回 403，待補合法 Token 連續排序與非管理員跨分類測試）、MC-004（訪客無法看到限管理員會議，待補開啟訪客模組讀取權後的對照與 `tufdl`／區塊測試）、MC-007（基本查詢與搜尋無誤，待補單引號 `FIELD()` 與特殊字元 LIKE）、MC-013（表單 label `for`、後台標題階層、操作鈕 `aria-label`、11 顆按鈕高度 44px 與對比度 9.36～12.88 皆實測達標；剩 Ztree 改父層鍵盤替代與區塊編輯／鍵盤焦點順序待補）。測試資料已於結束前全數刪除清理。
- 重新開啟：無。
- 未執行的驗證與原因：全域設定檔指定的 `mysql.cnf` 不存在，依規則略過線上資料庫連線與 `SHOW INDEX`／`EXPLAIN SELECT`；未建立一般會員帳號實測非管理員權限（MC-005）與跨分類排序（MC-003）。
- 建議接手順序：1. 請使用者決定 MC-008（tmp 公開檔政策）、MC-010（開新版號與調整 `min_php`/`min_xoops`＋`README`）、MC-014（schema／索引升級規劃）、MC-015（備註與報告內容是否需富文字 HTML）；2. 補一般會員帳號實測 MC-003／MC-004／MC-005。README 未更新：頂部為已釋出 3.2，依規則不擅自開新版。

### 2026-12-10 15:25 Asia/Taipei｜修正階段（依檢查並修正模式）

- 新發現：無新編號。核對 tadtools 原始碼（GitHub tad0616/tadtools：SweetAlert2 POST 不自動帶 Token、Ztree 拖曳／排序會帶 Token、Utility::query／power_chk／del_perm 簽章、TadUpFiles 預設白／黑名單）與 XOOPS/XoopsCore27 的 Frameworks/art 存在。
- 已修正：MC-001～MC-007、MC-009（核對後無需改程式）、MC-011、MC-012、MC-013、MC-016 狀態改「已修正但未驗證」；MC-008 僅檔名清理與路徑防護，tmp 公開保留政策待使用者決定；MC-013 分類樹拖曳鍵盤替代未做。變更 31 個程式／樣板／CSS／語系檔案（不含主對話先前補的 .gitignore 與本檔）：admin/header.php、admin/main.php、admin/power.php、admin/tad_meeting_cate_save_drag.php、admin/tad_meeting_cate_save_sort.php、blocks/tad_meeting_show1.php、class/Helper.php、class/Update.php、css/admin.css、css/module.css、function.php、include/onInstall.php、include/onUninstall.php、include/onUpdate.php、include/tad_meeting_search.php、index.php、language/english/main.php、language/tchinese_utf8/main.php、pdf.php、tad_meeting_data_save_sort.php、templates/blocks/tad_meeting_show1.tpl、templates/op_list_tad_meeting.tpl、templates/op_power.tpl、templates/op_show_one_tad_meeting.tpl、templates/op_tad_meeting_cate_form.tpl、templates/op_tad_meeting_form.tpl、templates/sub_data_edit_form.tpl、templates/sub_data_list.tpl、templates/tad_meeting_admin.tpl、templates/tad_meeting_index.tpl、word.php。流程影響：刪除改 POST 表單送出、報告刪除／編輯限管理員或擁有者、會議表單分類僅列有建立權者、列表／區塊／搜尋僅顯示有觀看權分類。
- 已驗證：僅靜態檢查（grep 殘留 PHP_SELF／SERVER_ADDR／$_POST／舊 Bootstrap class、git diff --check、括號平衡、無 BOM／CRLF 混入）。未 commit、未 push。
- 重新開啟：無。
- 未執行的驗證與原因：本機無 PHP CLI，未 lint（依 skill 不改用 PATH 上的 PHP）；無 XOOPS 2.7.4 測試站，未實測 CRUD、權限、排序 AJAX、附檔、PDF／Word、區塊、搜尋、對比與鍵盤。相容性矩陣：XOOPS 2.7.4、PHP 8.3／8.4／8.5、Smarty 3／4／5、jQuery 4.0、Bootstrap 5、無障礙 AAA 皆為「僅靜態檢查」。
- 建議接手順序：1. 測試站驗證 MC-001～MC-007 與 MC-011；2. 驗證 MC-012／MC-013 版面、對比、鍵盤與分類樹拖曳替代需求；3. 使用者決定 MC-008 tmp 政策、MC-010 開新版與 metadata、MC-014 schema／索引、MC-015 富文字。README 未更新：頂部為已釋出 3.2，依規則不擅自開新版。

### 2026-12-10 15:20 Asia/Taipei｜首次靜態檢查（全模組）

- 新發現：MC-001 至 MC-016（高 5、中 10、低 1）。涵蓋前台 `index.php`／`function.php`／`pdf.php`／`word.php`／排序 AJAX、後台 `admin/main.php`／`power.php`／分類排序與拖曳 AJAX、區塊、搜尋、安裝／升級／解除安裝、`class/`、`preloads/`、11 個樣板、CSS、SQL、雙語系（常數對照一致，另見 MC-016）。全模組 90 個檔案（不含 `.git`／`.codegraph`）；圖片等 binary 僅盤點未檢視內容。
- 已修正：無程式修正。本次僅新建 `AGENTS.md`、`CLAUDE.md`（只含 `@AGENTS.md`）與本檔。原因：取得原始碼後系統發出執行風險通知，要求未經使用者核准不得編輯該內容；故既有程式碼與 `.gitignore` 均未修改。`.gitignore` 尚缺指引的 7 條規則（`.codegraph/`、`.claude/settings.local.json`、`*-old.php`、`*-old.tpl`、`*_bak.php`、`/del*.php`、`*.md`），待核准後補齊；注意 `*.md` 會忽略 `AGENTS.md`／`CLAUDE.md`／`MODULE-CHECK.md`，提交時需 force-add 或加例外。
- 已驗證：僅靜態檢查。Smarty 4/5 樣板掃描（`{php}`、`includeq`、`foreachq`、原生 modifier、strftime `date_format` 等）無發現；未發現 `Wcag::amend()`；雙語系常數集合一致。
- 重新開啟：無。
- 未執行的驗證與原因：PHP lint 未執行（本機無 PHP CLI，且模組檢查設定檔不存在，依 skill 不改用 PATH 上的 PHP）；無 XOOPS 2.7.4 測試站與資料庫，未做頁面實測、EXPLAIN、對比與鍵盤實測；tadtools 原始碼不在本 repo，`Utility::power_chk()`／`TadUpFiles`／`SweetAlert` 實際行為未核對（MC-009）。相容性矩陣：XOOPS 2.7.4、PHP 8.3／8.4／8.5、Smarty 3／4／5、jQuery 4.0、Bootstrap 5、無障礙 AAA 皆為「僅靜態檢查」。
- 建議接手順序：1. 使用者核准後先補 `.gitignore` 並修正 MC-001、MC-002、MC-003（CSRF 與刪除）；2. MC-004、MC-005（權限與隱私）；3. MC-006、MC-007、MC-008、MC-011、MC-016；4. MC-012、MC-013；5. MC-009 核對 tadtools 後判定；6. MC-010、MC-014、MC-015 待使用者決定後處理。README 未更新：頂部為已釋出 3.2，且本次無程式變更。
