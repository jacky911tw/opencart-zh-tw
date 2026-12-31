# 更新日誌（opencart-zh-tw）

本檔案記錄 `opencart-zh-tw` 台灣正體中文版的變更內容；底層 OpenCart 核心更新請參考官方 [CHANGELOG.md](CHANGELOG.md)。

## [3.0.5.1-zh-tw.3] - 2027-01-01

### Added
- 後台 Summernote HTML 編輯器（`upload/admin/view/javascript/summernote/opencart.js`，標記 `// [zh-tw]`）新增台灣常用中文字體（`Noto Sans TC`、`微軟正黑體`、`新細明體`、`標楷體`、`PingFang TC`）與 `fontNamesIgnoreCheck` 防跨平台隱藏，並於字體下拉選單顯示中文別名（`思源黑體 (Noto Sans TC)`、`蘋方-繁 (PingFang TC)`）。

### Fixed
- 修正後台支付模組「銀行匯款或轉帳（`bank_transfer.php`）」與「貨到付款（`cod.php`）」之訂單金額提示文字（`help_total`），由「必須大於」改為更精準對應程式邏輯（`>=`）的「結帳時訂單金額必須大於等於此金額才可使用本付款方式。」。

## [3.0.5.1-zh-tw.2] - 2026-12-30

### Added
- 台灣（`country_id = 206`）前後台縣市下拉選單依地理北到南排序（基隆市 → 台北市 → … → 屏東縣 → 宜蘭縣 → 花蓮縣 → 台東縣 → 澎湖縣 → 金門縣 → 連江縣），不更動既有 `zone_id`，其他國家維持原字母排序。
- `scripts/verify-install.php` 新增 MySQL 8.0 台灣 22 縣市地理排序驗證斷言。

### Changed
- 前後台 9 支地址與運費估算表單模板改為台灣填寫順序（**國家 → 郵遞區號 → 縣市/地區 → 鄉鎮市區 → 地址 → 地址(補充)**，均標記 `{# [zh-tw] #}`）：
  - 前台：`account/address_form.twig`、`checkout/{payment_address,shipping_address,register,guest,guest_shipping}.twig`、`extension/total/shipping.twig`
  - 後台：`customer/customer_form.twig`（既有地址與動態新增地址）、`sale/order_form.twig`（帳單與配送地址）
- 統一初始 SQL（`opencart_zh_tw.sql`）、22 縣市、Release 標籤與文件用字全部使用「台」（台灣／新台幣／台北市／台中市／台南市／台東縣），避免台／臺混用。
- 純語系外掛包檔名精簡為 `opencart-<版本>.ocmod.zip`。

### Fixed
- 修正 OCMOD 程式碼替換管理（`column_left.php`、`modification.php`、`install.php`）與商品評論不支援 HTML 提示（`product.php`）用語，將指程式原始碼之「代碼」改為台灣慣用「程式碼」。

## [3.0.5.1-zh-tw.1] - 2026-12-26

### Added
- 基於 OpenCart 官方 Release `3.0.5.1` 建立台灣正體中文維護分支 `3.0.x.x-zh-tw`。
- 匯入完整 `admin`（221 檔）、`catalog`（156 檔）、`install`（10 檔）台灣正體中文（`zh-TW`）語系檔與國旗圖示。
- 新增獨立的台灣在地化初始 SQL（`upload/install/opencart_zh_tw.sql`），涵蓋預設 `zh-TW` 語系、新台幣 `TWD`、時區 `Asia/Taipei`、台灣現行 22 縣市、台灣本島／離島／全區 Geo Zones、5% 營業稅與系統狀態中文化，不修改官方 `upload/install/opencart.sql`。
- 新增 `scripts/check-lang.php` 語系完整性、PHP 8 佔位符、語法與 UTF-8 BOM 檢查腳本。
- 新增 `scripts/verify-install.php` MySQL 8.0 安裝 SQL 驗證腳本。
- 新增 GitHub Actions：`zh-tw-ci.yml`（PHP 8.1 / 8.4 語系檢查與 MySQL 8.0 安裝煙霧測試）與 `zh-tw-release.yml`（推送 Tag 自動打包完整安裝包與純語系 OCMOD 包）。
- 新增台灣正體中文版 `README.md` 與 `GLOSSARY.md`。

### Changed
- 最小化掛載 5 個官方安裝／升級檔案（均標記 `// [zh-tw]`）：
  - `upload/install/model/install/install.php` 與 `upload/install/cli_install.php`：安裝時自動接續執行 `opencart_zh_tw.sql`（支援自訂表前綴含 `TRUNCATE TABLE` / `UPDATE` / `DELETE FROM`）。
  - `upload/install/controller/startup/language.php`：正規化瀏覽器 `HTTP_ACCEPT_LANGUAGE` 權重與大小寫比對。
  - `upload/system/config/install.php`：安裝精靈預設語系改為 `zh-TW`。
  - `upload/install/model/upgrade/1010.php`：舊站升級缺少 `config_timezone` 時預設補入 `Asia/Taipei`。

### Fixed
- 修正 6 處可能導致 PHP 8 `sprintf` 異常或顯示錯誤的語系佔位符問題（`dashboard/activity.php`、`mail/forgotten.php`、`account/tracking.php`、`affiliate/success.php`、`credit_card/squareup.php`）。
- 清理 9 個語系檔中共 62 個已廢棄的舊版 key，與官方 `3.0.5.1` `en-gb` 100% 對齊。
