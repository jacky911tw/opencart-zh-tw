-- OpenCart Taiwan Traditional Chinese (zh-TW) Post-Install Localization SQL
-- Executed automatically after official install/opencart.sql during installation.
-- All table names use the `oc_` prefix, which the installer replaces with the chosen DB prefix.

-- 1. Country: Taiwan (country_id = 206) name and address format
UPDATE `oc_country` SET `name` = '臺灣', `address_format` = '{lastname}{firstname}, {postcode} {zone}{city}{address_1} {address_2}' WHERE `country_id` = 206;

-- 2. Language: Set default language (language_id = 1) to Traditional Chinese (Taiwan)
UPDATE `oc_language` SET `name` = '臺灣正體中文', `code` = 'zh-TW', `locale` = 'zh-TW,zh_TW.UTF-8,zh-tw,taiwan,chinese', `image` = 'zh-TW.png', `directory` = 'zh-TW' WHERE `language_id` = 1;

-- 3. Currency: Set default currency to New Taiwan Dollar (TWD)
TRUNCATE TABLE `oc_currency`;
INSERT INTO `oc_currency` (`currency_id`, `title`, `code`, `symbol_left`, `symbol_right`, `decimal_place`, `value`, `status`, `date_modified`) VALUES
(1, '新台幣', 'TWD', '$', '', '0', 1.00000000, 1, NOW());

-- 4. Store Default Settings (Taiwan timezone, locale, currency, and default store info)
UPDATE `oc_setting` SET `value` = 'OpenCart 網路商店' WHERE `code` = 'config' AND `key` = 'config_meta_title';
UPDATE `oc_setting` SET `value` = 'OpenCart 是一套開源電商系統' WHERE `code` = 'config' AND `key` = 'config_meta_description';
UPDATE `oc_setting` SET `value` = 'OpenCart 網路商店' WHERE `code` = 'config' AND `key` = 'config_name';
UPDATE `oc_setting` SET `value` = '商店店長' WHERE `code` = 'config' AND `key` = 'config_owner';
UPDATE `oc_setting` SET `value` = '206' WHERE `code` = 'config' AND `key` = 'config_country_id';
UPDATE `oc_setting` SET `value` = '3136' WHERE `code` = 'config' AND `key` = 'config_zone_id';
UPDATE `oc_setting` SET `value` = 'Asia/Taipei' WHERE `code` = 'config' AND `key` = 'config_timezone';
UPDATE `oc_setting` SET `value` = 'zh-TW' WHERE `code` = 'config' AND `key` = 'config_language';
UPDATE `oc_setting` SET `value` = 'zh-TW' WHERE `code` = 'config' AND `key` = 'config_admin_language';
UPDATE `oc_setting` SET `value` = 'TWD' WHERE `code` = 'config' AND `key` = 'config_currency';

-- 5. Taiwan 22 Counties & Cities (country_id = 206)
DELETE FROM `oc_zone` WHERE `country_id` = 206;
INSERT INTO `oc_zone` (`zone_id`, `country_id`, `name`, `code`, `status`) VALUES
(3135, 206, '基隆市', 'KL', 1),
(3136, 206, '臺北市', 'TP', 1),
(3137, 206, '新北市', 'NTP', 1),
(3138, 206, '桃園市', 'TY', 1),
(3139, 206, '新竹市', 'HC', 1),
(3140, 206, '新竹縣', 'HCC', 1),
(3141, 206, '苗栗縣', 'MLC', 1),
(3142, 206, '臺中市', 'TC', 1),
(3143, 206, '彰化縣', 'JHC', 1),
(3144, 206, '南投縣', 'NTC', 1),
(3145, 206, '雲林縣', 'ULC', 1),
(3146, 206, '嘉義市', 'JY', 1),
(3147, 206, '嘉義縣', 'JYC', 1),
(3148, 206, '臺南市', 'TN', 1),
(3149, 206, '高雄市', 'KH', 1),
(3150, 206, '屏東縣', 'PTC', 1),
(3151, 206, '臺東縣', 'TTC', 1),
(3152, 206, '花蓮縣', 'HLC', 1),
(3153, 206, '宜蘭縣', 'YLC', 1),
(3154, 206, '澎湖縣', 'PHC', 1),
(3155, 206, '金門縣', 'KMC', 1),
(3156, 206, '連江縣', 'LCHC', 1);

-- 6. Geo Zones (Taiwan Offshore Islands / Main Island / All Taiwan)
TRUNCATE TABLE `oc_geo_zone`;
INSERT INTO `oc_geo_zone` (`geo_zone_id`, `name`, `description`, `date_modified`, `date_added`) VALUES
(3, '臺灣離島', '澎湖、金門、馬祖地區', NOW(), NOW()),
(4, '臺灣本島', '臺灣本島', NOW(), NOW()),
(5, '臺灣地區', '臺灣本島+離島', NOW(), NOW());

TRUNCATE TABLE `oc_zone_to_geo_zone`;
INSERT INTO `oc_zone_to_geo_zone` (`zone_to_geo_zone_id`, `country_id`, `zone_id`, `geo_zone_id`, `date_added`, `date_modified`) VALUES
(125, 206, 3154, 3, NOW(), NOW()),
(126, 206, 3155, 3, NOW(), NOW()),
(127, 206, 3156, 3, NOW(), NOW()),
(128, 206, 3135, 4, NOW(), NOW()),
(129, 206, 3136, 4, NOW(), NOW()),
(130, 206, 3137, 4, NOW(), NOW()),
(131, 206, 3138, 4, NOW(), NOW()),
(132, 206, 3139, 4, NOW(), NOW()),
(133, 206, 3140, 4, NOW(), NOW()),
(134, 206, 3141, 4, NOW(), NOW()),
(135, 206, 3142, 4, NOW(), NOW()),
(136, 206, 3143, 4, NOW(), NOW()),
(137, 206, 3144, 4, NOW(), NOW()),
(138, 206, 3145, 4, NOW(), NOW()),
(139, 206, 3146, 4, NOW(), NOW()),
(140, 206, 3147, 4, NOW(), NOW()),
(141, 206, 3148, 4, NOW(), NOW()),
(142, 206, 3149, 4, NOW(), NOW()),
(143, 206, 3150, 4, NOW(), NOW()),
(144, 206, 3151, 4, NOW(), NOW()),
(145, 206, 3152, 4, NOW(), NOW()),
(146, 206, 3153, 4, NOW(), NOW()),
(147, 206, 3135, 5, NOW(), NOW()),
(148, 206, 3136, 5, NOW(), NOW()),
(149, 206, 3137, 5, NOW(), NOW()),
(150, 206, 3138, 5, NOW(), NOW()),
(151, 206, 3139, 5, NOW(), NOW()),
(152, 206, 3140, 5, NOW(), NOW()),
(153, 206, 3141, 5, NOW(), NOW()),
(154, 206, 3142, 5, NOW(), NOW()),
(155, 206, 3143, 5, NOW(), NOW()),
(156, 206, 3144, 5, NOW(), NOW()),
(157, 206, 3145, 5, NOW(), NOW()),
(158, 206, 3146, 5, NOW(), NOW()),
(159, 206, 3147, 5, NOW(), NOW()),
(160, 206, 3148, 5, NOW(), NOW()),
(161, 206, 3149, 5, NOW(), NOW()),
(162, 206, 3150, 5, NOW(), NOW()),
(163, 206, 3151, 5, NOW(), NOW()),
(164, 206, 3152, 5, NOW(), NOW()),
(165, 206, 3153, 5, NOW(), NOW()),
(166, 206, 3154, 5, NOW(), NOW()),
(167, 206, 3155, 5, NOW(), NOW()),
(168, 206, 3156, 5, NOW(), NOW());

-- 7. Tax Classes, Rates, and Rules (Taiwan 5% VAT)
UPDATE `oc_tax_class` SET `title` = '應稅商品', `description` = '應稅商品' WHERE `tax_class_id` = 9;
UPDATE `oc_tax_class` SET `title` = '下載型商品', `description` = '下載型商品，如軟體、圖檔。' WHERE `tax_class_id` = 10;

UPDATE `oc_tax_rate` SET `geo_zone_id` = 5, `name` = '營業稅 (5%)', `rate` = '5.0000', `type` = 'P', `date_modified` = NOW() WHERE `tax_rate_id` = 86;
DELETE FROM `oc_tax_rate` WHERE `tax_rate_id` = 87;
DELETE FROM `oc_tax_rate_to_customer_group` WHERE `tax_rate_id` = 87;
DELETE FROM `oc_tax_rule` WHERE `tax_rate_id` = 87;

-- 8. Customer Group & User Group Names (preserves official administrator permissions JSON)
UPDATE `oc_customer_group_description` SET `name` = '一般會員', `description` = '預設群組' WHERE `customer_group_id` = 1 AND `language_id` = 1;
UPDATE `oc_user_group` SET `name` = '最高管理員' WHERE `user_group_id` = 1;
UPDATE `oc_user_group` SET `name` = '一般管理員' WHERE `user_group_id` = 10;

-- 9. Information Pages & SEO URLs
UPDATE `oc_information_description` SET `title` = '隱私權保護', `description` = '&lt;p&gt;\r\n 隱私權保護&lt;/p&gt;\r\n', `meta_title` = '隱私權保護' WHERE `information_id` = 3 AND `language_id` = 1;
UPDATE `oc_information_description` SET `title` = '關於我們', `description` = '&lt;p&gt;\r\n 關於我們&lt;/p&gt;\r\n', `meta_title` = '關於我們' WHERE `information_id` = 4 AND `language_id` = 1;
UPDATE `oc_information_description` SET `title` = '服務條款', `description` = '&lt;p&gt;\r\n 服務條款&lt;/p&gt;\r\n', `meta_title` = '服務條款' WHERE `information_id` = 5 AND `language_id` = 1;
UPDATE `oc_information_description` SET `title` = '購物須知', `description` = '&lt;p&gt;\r\n 購物須知&lt;/p&gt;\r\n', `meta_title` = '購物須知' WHERE `information_id` = 6 AND `language_id` = 1;

UPDATE `oc_seo_url` SET `keyword` = '隱私權保護' WHERE `query` = 'information_id=3' AND `language_id` = 1;
UPDATE `oc_seo_url` SET `keyword` = '關於我們' WHERE `query` = 'information_id=4' AND `language_id` = 1;
UPDATE `oc_seo_url` SET `keyword` = '服務條款' WHERE `query` = 'information_id=5' AND `language_id` = 1;
UPDATE `oc_seo_url` SET `keyword` = '購物須知' WHERE `query` = 'information_id=6' AND `language_id` = 1;

-- 10. Layouts
UPDATE `oc_layout` SET `name` = '首頁(Home)' WHERE `layout_id` = 1;
UPDATE `oc_layout` SET `name` = '商品(Product)' WHERE `layout_id` = 2;
UPDATE `oc_layout` SET `name` = '商品分類(Category)' WHERE `layout_id` = 3;
UPDATE `oc_layout` SET `name` = '預設(Default)' WHERE `layout_id` = 4;
UPDATE `oc_layout` SET `name` = '品牌(Manufacturer)' WHERE `layout_id` = 5;
UPDATE `oc_layout` SET `name` = '帳號(Account)' WHERE `layout_id` = 6;
UPDATE `oc_layout` SET `name` = '結帳(Checkout)' WHERE `layout_id` = 7;
UPDATE `oc_layout` SET `name` = '聯絡我們(Contact)' WHERE `layout_id` = 8;
UPDATE `oc_layout` SET `name` = '網站導覽(Sitemap)' WHERE `layout_id` = 9;
UPDATE `oc_layout` SET `name` = '推薦機制(Affiliate)' WHERE `layout_id` = 10;
UPDATE `oc_layout` SET `name` = '商店資訊(Information)' WHERE `layout_id` = 11;
UPDATE `oc_layout` SET `name` = '商品比較(Compare)' WHERE `layout_id` = 12;
UPDATE `oc_layout` SET `name` = '商品搜尋(Search)' WHERE `layout_id` = 13;

-- 11. Length & Weight Classes
UPDATE `oc_length_class_description` SET `title` = '公分' WHERE `length_class_id` = 1 AND `language_id` = 1;
UPDATE `oc_length_class_description` SET `title` = '毫米' WHERE `length_class_id` = 2 AND `language_id` = 1;
UPDATE `oc_length_class_description` SET `title` = '英吋' WHERE `length_class_id` = 3 AND `language_id` = 1;

UPDATE `oc_weight_class_description` SET `title` = '公斤' WHERE `weight_class_id` = 1 AND `language_id` = 1;
UPDATE `oc_weight_class_description` SET `title` = '公克' WHERE `weight_class_id` = 2 AND `language_id` = 1;
UPDATE `oc_weight_class_description` SET `title` = '磅' WHERE `weight_class_id` = 5 AND `language_id` = 1;
UPDATE `oc_weight_class_description` SET `title` = '盎司' WHERE `weight_class_id` = 6 AND `language_id` = 1;

-- 12. Order, Stock, and Return Statuses / Reasons / Actions
UPDATE `oc_order_status` SET `name` = '待處理' WHERE `order_status_id` = 1 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '處理中' WHERE `order_status_id` = 2 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已出貨' WHERE `order_status_id` = 3 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已完成' WHERE `order_status_id` = 5 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已取消' WHERE `order_status_id` = 7 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已拒絕' WHERE `order_status_id` = 8 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '取消沖正' WHERE `order_status_id` = 9 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '失敗的' WHERE `order_status_id` = 10 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已退款' WHERE `order_status_id` = 11 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已沖正' WHERE `order_status_id` = 12 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '爭議退款' WHERE `order_status_id` = 13 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已過期' WHERE `order_status_id` = 14 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '已處理' WHERE `order_status_id` = 15 AND `language_id` = 1;
UPDATE `oc_order_status` SET `name` = '無效的' WHERE `order_status_id` = 16 AND `language_id` = 1;

UPDATE `oc_stock_status` SET `name` = '缺貨' WHERE `stock_status_id` = 5 AND `language_id` = 1;
UPDATE `oc_stock_status` SET `name` = '需等 2-3 天' WHERE `stock_status_id` = 6 AND `language_id` = 1;
UPDATE `oc_stock_status` SET `name` = '有現貨' WHERE `stock_status_id` = 7 AND `language_id` = 1;
UPDATE `oc_stock_status` SET `name` = '預購' WHERE `stock_status_id` = 8 AND `language_id` = 1;

UPDATE `oc_return_action` SET `name` = '已退款' WHERE `return_action_id` = 1 AND `language_id` = 1;
UPDATE `oc_return_action` SET `name` = '已轉入購物抵用金' WHERE `return_action_id` = 2 AND `language_id` = 1;
UPDATE `oc_return_action` SET `name` = '已換貨' WHERE `return_action_id` = 3 AND `language_id` = 1;

UPDATE `oc_return_reason` SET `name` = '到貨時已有毀損' WHERE `return_reason_id` = 1 AND `language_id` = 1;
UPDATE `oc_return_reason` SET `name` = '與訂購商品不符' WHERE `return_reason_id` = 2 AND `language_id` = 1;
UPDATE `oc_return_reason` SET `name` = '訂單資料有誤' WHERE `return_reason_id` = 3 AND `language_id` = 1;
UPDATE `oc_return_reason` SET `name` = '瑕疵品，請詳細描述' WHERE `return_reason_id` = 4 AND `language_id` = 1;
UPDATE `oc_return_reason` SET `name` = '其他，請詳細描述' WHERE `return_reason_id` = 5 AND `language_id` = 1;

UPDATE `oc_return_status` SET `name` = '退換處理中' WHERE `return_status_id` = 1 AND `language_id` = 1;
UPDATE `oc_return_status` SET `name` = '等待退換' WHERE `return_status_id` = 2 AND `language_id` = 1;
UPDATE `oc_return_status` SET `name` = '處理完成' WHERE `return_status_id` = 3 AND `language_id` = 1;

-- 13. Coupons, Voucher Themes, and Sample Options
UPDATE `oc_coupon` SET `name` = '九折優惠券' WHERE `coupon_id` = 4;
UPDATE `oc_coupon` SET `name` = '免運費優惠' WHERE `coupon_id` = 5;
UPDATE `oc_coupon` SET `name` = '百元抵用券', `discount` = '100.0000', `total` = '100.0000' WHERE `coupon_id` = 6;

UPDATE `oc_voucher_theme_description` SET `name` = '聖誕節' WHERE `voucher_theme_id` = 6 AND `language_id` = 1;
UPDATE `oc_voucher_theme_description` SET `name` = '生日' WHERE `voucher_theme_id` = 7 AND `language_id` = 1;
UPDATE `oc_voucher_theme_description` SET `name` = '一般' WHERE `voucher_theme_id` = 8 AND `language_id` = 1;

UPDATE `oc_option_description` SET `name` = 'Radio(單選)' WHERE `option_id` = 1 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Checkbox(可複選)' WHERE `option_id` = 2 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Text(文字框)' WHERE `option_id` = 4 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Select(下拉選單)' WHERE `option_id` = 5 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Textarea(多行文字框)' WHERE `option_id` = 6 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'File(檔案)' WHERE `option_id` = 7 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Date(日期)' WHERE `option_id` = 8 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Time(時間)' WHERE `option_id` = 9 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Date &amp; Time(日期時間)' WHERE `option_id` = 10 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Size(尺寸)' WHERE `option_id` = 11 AND `language_id` = 1;
UPDATE `oc_option_description` SET `name` = 'Delivery Date(到貨日期)' WHERE `option_id` = 12 AND `language_id` = 1;

UPDATE `oc_option_value_description` SET `name` = '選項一' WHERE `option_value_id` = 23 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '選項二' WHERE `option_value_id` = 24 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '中' WHERE `option_value_id` = 31 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '小' WHERE `option_value_id` = 32 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '紅色' WHERE `option_value_id` = 39 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '藍色' WHERE `option_value_id` = 40 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '綠色' WHERE `option_value_id` = 41 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '黃色' WHERE `option_value_id` = 42 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '大' WHERE `option_value_id` = 43 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '選項三' WHERE `option_value_id` = 44 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '選項四' WHERE `option_value_id` = 45 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '小' WHERE `option_value_id` = 46 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '中' WHERE `option_value_id` = 47 AND `language_id` = 1;
UPDATE `oc_option_value_description` SET `name` = '大' WHERE `option_value_id` = 48 AND `language_id` = 1;
