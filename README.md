# OpenCart 台灣正體中文版（opencart-zh-tw）

本專案為 [OpenCart 官方儲存庫](https://github.com/opencart/opencart) 正式發行版的**純粹台灣正體中文（`zh-TW`）在地化維護版本**，專注於提供乾淨、低侵入、易於跟進官方升級的台灣在地化開箱即用套件。

- **目前對應官方版本**：OpenCart `3.0.5.1`（`3.0.x.x` 長期穩定維護線）
- **支援 PHP 版本**：PHP `8.1` ～ `8.5`（與官方 `3.0.5.1` 一致）
- **授權條款**：GNU General Public License v3.0（GPL-3.0+）

---

## 下載方式（GitHub Releases）

每次發版均由 GitHub Actions 自動建置並提供兩種套件：

1. **完整安裝包**（`opencart-<版本>-zh-tw.<修訂>.zip`）
   - 適合**全新安裝**或**舊版升級**，已內含 Composer `vendor/` 相依套件、台灣正體中文前後台與安裝精靈，以及台灣在地化初始資料。
2. **純繁中語系外掛包**（`opencart-<版本>-zh-tw.<修訂>.ocmod.zip`）
   - 適合**已經安裝官方英文版 OpenCart 3.0.5.x** 的商店，可直接透過後台「擴充模組安裝」上傳啟用。

---

## 台灣在地化內容

- **完整正體中文語系（`zh-TW`）**：涵蓋前台（`catalog`）、後台（`admin`）、安裝與升級精靈（`install`），並通過自動化腳本比對官方 `en-gb`（0 缺漏 key、0 廢棄 key、0 PHP 8 `sprintf` 佔位符錯誤、0 UTF-8 BOM）。
- **前端套件中文化**：預設啟用 Summernote 編輯器（`zh-TW`，並內建思源黑體／微軟正黑體／新細明體／標楷體／蘋方-繁中文字體選項）與 Datepicker 日曆（`zh-tw`）繁體中文語系。
- **獨立台灣預設資料（全新安裝時自動套用）**：
  - 預設語系：`zh-TW`（台灣正體中文）
  - 預設幣別：`TWD`（新台幣，小數位數 `0`）
  - 預設時區：`Asia/Taipei`
  - 台灣地址格式、**現行 22 縣市**（含六都與離島、下拉由北到南排序）與**前後台台灣地址表單順序**（國家 → 郵遞區號 → 縣市/地區 → 鄉鎮市區 → 地址 → 地址(補充)）
  - 預設區域群組（Geo Zones）：台灣本島、台灣離島（澎湖／金門／連江）、台灣地區
  - 預設稅率：台灣營業稅（5%）
  - 系統狀態（訂單狀態、庫存狀態、退換貨原因／動作／狀態）、版面名稱、長度／重量單位、商店資訊頁與範例選項中文化

---

## 與官方原始碼的差異清單（最小侵入設計）

為了確保未來追蹤官方新版（如 `3.0.5.2`、`3.0.6.0`）時能無痛合併，**官方 `upload/install/opencart.sql` 完全保持原貌不修改**，所有改動集中如下：

### 新增檔案
| 路徑 | 用途 |
| :--- | :--- |
| `upload/admin/language/zh-TW/` | 後台台灣正體中文語系檔與國旗圖 |
| `upload/catalog/language/zh-TW/` | 前台台灣正體中文語系檔與國旗圖 |
| `upload/install/language/zh-TW/` | 安裝與升級精靈台灣正體中文語系檔與國旗圖 |
| `upload/install/opencart_zh_tw.sql` | 獨立台灣在地化初始 SQL（僅全新安裝時自動執行） |
| `scripts/check-lang.php` | 語系完整度、PHP 8 佔位符、語法與 BOM 檢查工具 |
| `scripts/verify-install.php` | MySQL 8.0 安裝 SQL 驗證腳本 |
| `.github/workflows/zh-tw-ci.yml` | 語系檢查與安裝煙霧測試 CI |
| `.github/workflows/zh-tw-release.yml` | 推送 Tag 自動打包完整安裝包與 OCMOD 語系包 |

### 修改官方檔案（7 支 PHP ＋ 9 支地址 Twig 模板 ＋ 1 支 JS，均標記 `// [zh-tw]` 或 `{# [zh-tw] #}`）
| 檔案 | 修改說明 |
| :--- | :--- |
| `upload/install/model/install/install.php` | 全新安裝執行完官方 `opencart.sql` 後，自動接續執行 `opencart_zh_tw.sql`（支援自訂表前綴） |
| `upload/install/cli_install.php` | CLI 安裝同步執行 `opencart_zh_tw.sql` |
| `upload/install/controller/startup/language.php` | 正規化瀏覽器 `HTTP_ACCEPT_LANGUAGE`（去除 `;q=...` 權重並忽略大小寫），讓中文瀏覽器穩定進入繁中安裝畫面 |
| `upload/system/config/install.php` | 將安裝精靈預設語系設為 `zh-TW` |
| `upload/install/model/upgrade/1010.php` | 舊站升級時若原本缺少 `config_timezone`，預設補入 `Asia/Taipei` |
| `upload/catalog/model/localisation/zone.php` | 台灣（`country_id = 206`）縣市下拉選單依地理北到南排序（他國維持原字母排序） |
| `upload/admin/model/localisation/zone.php` | 後台台灣縣市下拉選單同步依地理北到南排序 |
| `upload/catalog/view/theme/default/template/{account/address_form,checkout/payment_address,checkout/shipping_address,checkout/register,checkout/guest,checkout/guest_shipping,extension/total/shipping}.twig` | 前台地址與運費估算表單改為台灣填寫順序（國家 → 郵遞區號 → 縣市/地區 → 鄉鎮市區 → 地址 → 地址(補充)）；完整安裝包生效，純語系包不覆蓋模板 |
| `upload/admin/view/template/{customer/customer_form,sale/order_form}.twig` | 後台會員管理（含動態新增地址）與訂單管理（帳單／配送地址）表單同步改為台灣填寫順序 |
| `upload/admin/view/javascript/summernote/opencart.js` | 後台 Summernote HTML 編輯器加入台灣常用中文字體選項（保留標準 CSS 字體名並於選單顯示中文別名） |

---

## 安裝與升級指引

### 全新安裝
1. 下載 Release 內的 `opencart-<版本>-zh-tw.<修訂>.zip` 並解壓縮。
2. 將 `upload/` 內檔案上傳至網站根目錄，將 `config-dist.php` 與 `admin/config-dist.php` 更名為 `config.php` 與 `admin/config.php`。
3. 透過瀏覽器開啟網站，依照繁體中文安裝精靈完成設定。
4. 安裝完成後刪除 `install/` 目錄。

### 舊版升級注意事項

升級流程（`upgrade/upgrade`）**不會執行 `opencart_zh_tw.sql`**，不會覆蓋既有商店的幣別、縣市、稅率或設定資料。

> [!WARNING]
> 1. **務必先備份**：升級前請完整備份資料庫與網站檔案，並參考官方 [UPGRADE.md](UPGRADE.md)。
> 2. **Linux / Docker 主機語系大小寫**：本版語系目錄為 **`zh-TW`**；若舊站資料庫仍為全小寫 `zh-tw`，升級後會因找不到目錄而退回英文（或讀取舊檔），請先完成下方的 `zh-tw` → `zh-TW` 遷移步驟。
> 3. **升級後必做**：進後台「擴充模組管理 → 程式碼修改」點**重新整理**，並進「商店設定」確認時區（`Asia/Taipei`）後**儲存**一次。

<details>
<summary>舊站為全小寫 <code>zh-tw</code> 的遷移步驟（點此展開）</summary>

本專案升級腳本不擅動舊站既有資料庫。若需遷移至 `zh-TW`：
1. 先將舊站第三方外掛的翻譯檔從 `language/zh-tw/` 併入 `language/zh-TW/`。
2. 執行以下 SQL（請將 `oc_` 替換為您的實際表前綴）：
   ```sql
   UPDATE `oc_language` SET `code` = 'zh-TW', `directory` = 'zh-TW', `image` = 'zh-TW.png' WHERE `code` = 'zh-tw';
   UPDATE `oc_setting` SET `value` = 'zh-TW' WHERE `key` IN ('config_language', 'config_admin_language') AND `value` = 'zh-tw';
   ```
3. 清除系統快取與瀏覽器 Cookie。

</details>

---

## 維護與追蹤官方新版流程

```bash
# 1. 抓取官方最新 Release Tags
git fetch upstream --tags

# 2. 合併官方正式發行 Tag（例如 3.0.5.2）
git checkout 3.0.x.x-zh-tw
git merge 3.0.5.2

# 3. 執行語系差異與 PHP 8 佔位符健檢，依報告補齊翻譯
php scripts/check-lang.php

# 4. 確認無誤後打上 Release Tag，GitHub Actions 將自動建置並發布 Release
git tag -a 3.0.5.2-zh-tw.1 -m "Release OpenCart 3.0.5.2-zh-tw.1"
git push origin 3.0.x.x-zh-tw 3.0.5.2-zh-tw.1
```

翻譯用語規範請參考 [GLOSSARY.md](GLOSSARY.md)，版本變更紀錄請見 [CHANGELOG-zh-tw.md](CHANGELOG-zh-tw.md)。
