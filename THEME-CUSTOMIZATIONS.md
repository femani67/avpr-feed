# تغییرات سفارشی پوسته‌ها (avpr.ir و avpr.ir/shop)

> **قبل از هر به‌روزرسانی یا تعویض پوسته این فایل را بخوانید.**
> هر تغییری که مستقیم در فایل‌های پوسته داده شده، با به‌روزرسانی پوسته پاک می‌شود و باید دوباره اعمال شود.
> هر تغییر تازه‌ای هم که در پوسته داده می‌شود، باید همین‌جا ثبت شود.

آخرین به‌روزرسانی: ۲۹ آبان ۱۴۰۵ (2026-11-20)

---

## ۱. سایت اصلی avpr.ir — پوستهٔ FarsiNews

> **۹ دی ۱۴۰۵ (2026-12-30):** FarsiNews از 2.9 به **3.0** به‌روز شد، چون ionCube Loader 15.5 سرور فایل‌های رمزگذاری‌شدهٔ 2.9 را «unauthorised encoder» می‌دانست و سایت 500 می‌داد.
> در 3.0 فقط `RTL_License_eea7b2a446077f39.php` رمزگذاری شده؛ `functions.php` باز است، ولی باز هم چیزی به آن اضافه نکنید.
> نسخهٔ قدیمی (با همهٔ تغییرهای جدول «الف») در `wp-content/themes/FarsiNews-2.9-old/` نگه داشته شده. افزونهٔ `RTL-CareUnit` سایت اصلی (رمزگذاری 2025-04) هم همین خطا را داشت؛ با نسخهٔ تازهٔ فروشگاه (رمزگذاری 2026-10-21) جایگزین شد و فعال است. نسخهٔ قدیمی در `RTL-CareUnit.off`. بستهٔ 3.0 در `/domains/avpr.ir/fn30.zip` است.

### الف) تغییرات مستقیم در فایل‌های پوسته (با به‌روزرسانی پاک می‌شوند)

| فایل | تغییر |
|---|---|
| `inc/theme/header/comfort.php` | بلوک `<style id="avpr-logo-css">`: اندازهٔ لوگوی هدر و فوتر (فوتر ۴۰px)، چیدمان منو در عرض ≥1200px، عرض `.leftSide`، استایل آیکون سبد خرید و عدد روی آن |
| `inc/theme/header/comfort.php` | داخل `.leftSide`: لینک سبد خرید فروشگاه `<a class="avpr-cart" href="https://avpr.ir/shop/cart/">` با `<span class="avpr-cart-count">` |
| `inc/theme/header/comfort.php` | بعد از `</header>`: اسکریپت `<script id="avpr-cart-sync">` که از `/shop/wp-json/wc/store/v1/cart` تعداد کالاهای سبد را می‌خواند و روی آیکون نشان می‌دهد |
| `inc/theme/index/slider.php` | (در 3.0 دوباره اعمال شد: به‌جای `meta_key showInSlider`) اسلایدر فقط از دسته‌های `267,264,265,107` و بدون نوشته‌های سنجاق‌شده؛ تیتر کوتاه از متای `avpr_short_title` (اگر خالی بود، تیتر تا اولین «؟» یا «؛»)؛ تیتر کامل در `title` |
| `index.php` | بلوک «مصاحبه‌ها» (دستهٔ 294) زیر بخش اخبار ایرلاین‌ها |

### ب) تغییرات امن (با به‌روزرسانی پوسته پاک نمی‌شوند)

- **نمایش ← سفارشی‌سازی ← CSS اضافی** (برای پوستهٔ FarsiNews):
  - `.author_box{display:none!important}` — پنهان کردن کادر «نویسنده» زیر مطالب
  - رونوشت کامل CSS بلوک `avpr-logo-css`؛ پس اگر comfort.php بازنویسی شد، ظاهر لوگو و آیکون سبد خرید حفظ می‌شود
  - توجه: CSS اضافی به نام پوسته وابسته است؛ با **تعویض** پوسته (نه به‌روزرسانی) باید به پوستهٔ جدید منتقل شود.
- **ابزارک** `ads_widget-3` در `right-sidebar`: گیف تبلیغ تقویم فاخته (`faakhte-calendar-ad-sm.gif`) با لینک به صفحهٔ خرید تقویم
- **افزونهٔ** `avpr-feed-importer`: ثبت و ذخیرهٔ متای `avpr_short_title`
- **افزونهٔ** `AVPR Site Kit` (`wp-content/plugins/avpr-site-kit/`، سورس در `wordpress/avpr-site-kit/` همین مخزن): پشتیبان خودکار ردیف‌های جدول «الف».
  هر بار فایل پوسته را نگاه می‌کند؛ اگر تغییر ما در آن نبود (یعنی پوسته به‌روز شده)، خودش آن بخش را می‌سازد و اگر بود، کاری نمی‌کند تا چیزی دوتا نشود:
  - آیکون سبد خرید و عدد آن ← اگر `comfort.php` شامل `avpr-cart` نباشد، با جاوااسکریپت در `.leftSide` هدر اضافه می‌شود
  - تیتر کوتاه اسلایدر ← اگر `slider.php` شامل `avpr_short_title` نباشد، از فیلتر `the_title` برای تیتر بعد از تصویر `slider_image` استفاده می‌کند
  - بخش «گفت‌وگو و یادداشت» ← اگر `index.php` شامل `avpr_iv` نباشد، بعد از بخش آخرین اخبار اضافه می‌شود
  - پنهان کردن کادر نویسنده (CSS)
  - **فونت فرهنگ برای کل سایت** (از نسخهٔ 1.1): ۹ وزن فونت داخل پوشهٔ `fonts/` افزونه است و همراه آن می‌ماند؛ متن Regular (400)، تیتر خبر و میان‌تیترها Black (900)، سرتیتر بخش‌ها ExtraBold (800)، عنوان کارت‌ها Bold (700)، منو و روتیتر Medium (500)، تاریخ و توضیح عکس Light (300)؛ فاصلهٔ پاراگراف‌ها و میان‌تیترهای متن خبر (`.posts_desc`) هم همین‌جا تنظیم شده. آیکون‌ها (bootstrap-icons و …) از فونت جدا شده‌اند.
  - آزمایش: مدیر سایت با `?avpr_kit_force=1` حالتِ «پوستهٔ به‌روزشده» را شبیه‌سازی می‌کند.
  - **محدودیت:** فیلتر دسته‌های اسلایدر (`267,264,265,107`) را افزونه نمی‌تواند برگرداند؛ بعد از به‌روزرسانی، اسلایدر از تنظیمات خود پوسته پیروی می‌کند.

### بعد از به‌روزرسانی FarsiNews چه باید کرد
1. لازم نیست کاری بکنید؛ افزونهٔ AVPR Site Kit و CSS اضافی همه‌چیز را نگه می‌دارند. صفحهٔ اول و یک خبر را یک بار نگاه کنید.
2. اگر محدود بودن اسلایدر به دسته‌های خبری مهم است، فقط آرایهٔ `cat` را در `inc/theme/index/slider.php` دوباره اضافه کنید.
3. اگر ساختار HTML هدر پوسته عوض شده باشد (مثلاً `.leftSide` نباشد)، آیکون سبد اضافه نمی‌شود و باید انتخابگر در افزونه اصلاح شود.

---

## ۲. فروشگاه avpr.ir/shop — پوستهٔ WoodMart (نسخهٔ 8.6.8، از ۹ دی ۱۴۰۵)

> **2026-12-30:** به‌خاطر همان خطای ionCube 15.5، WoodMart از 8.0.6 به 8.6.8 (بستهٔ woodmart-update-8_6_7) و woodmart-core از 1.1.0 به 1.1.9 به‌روز شد. نسخه‌های قدیمی: `themes/woodmart-8.0.6-old` و `plugins/woodmart-core-1.1.0-old`. زیپ‌ها در `/domains/avpr.ir/`. صفحهٔ اول، محصول، سبد، تسویه، حساب و Store API بررسی شد: 200 بدون خطا.

**هیچ فایلی از پوستهٔ WoodMart دستی ویرایش نشده است.** همهٔ تنظیمات در پایگاه‌داده است و با به‌روزرسانی پوسته پاک نمی‌شود:

- تنظیمات پوسته (`xts-woodmart-options`): بنر بالای هدر، پاپ‌آپ، پیام کوکی، دکمه‌های شناور شبکه‌های اجتماعی، علاقه‌مندی‌ها، مقایسه، نمایش سریع و راهنمای سایز خاموش؛ چیدمان تمام‌عرض؛ ابزارک‌های فوتر خاموش؛ متن کپی‌رایت و لینک‌های «قوانین» و «حریم خصوصی»
- سربرگ‌ساز: سربرگ `default_header` («AVPR Shop header») با لوگوی AVPR SHOP (رسانهٔ 15571)، منو، حساب کاربری و سبد
- صفحهٔ اول (برگهٔ 15590) با CSS درون‌برگه‌ای؛ منوی «منوی فروشگاه» (125)؛ برگه‌های قوانین (15591) و حریم خصوصی (15601)

اگر روزی فایل‌های WoodMart ویرایش شد، اینجا ثبت کنید؛ و بهتر است به‌جای آن از پوستهٔ فرزند (child theme) استفاده شود.

### افزونه‌های اختصاصی فروشگاه (۶ آذر ۱۴۰۵) — سورس در `wordpress/shop/`
- **AVPR کارت به کارت** (`avpr-card2card`): درگاه کارت به کارت، فرم رسید، تطبیق با پیامک بانک (آدرس دریافت پیامک در «ووکامرس ← پیامک‌های بانک»).
- **AVPR صفحهٔ اول فروشگاه** (`avpr-shop-home`): منوی «اسلایدهای فروشگاه» برای اسلایدر صفحهٔ اول (شورت‌کد `[avpr_slider]`)، و نمایش جداگانهٔ قیمت هر نوع نسخه (چاپی/PDF) به‌جای بازهٔ قیمت.
- صفحهٔ اول فروشگاه (برگهٔ 15590): اسلایدر + دسته‌بندی‌ها + تازه‌ترین محصولات؛ همه خودکار از محصولات و دسته‌ها پر می‌شوند.
- برگه‌های معرفی: «تقویم و اپلیکیشن فاخته» (`/shop/faakhte/`)، «جزوه‌های آموزشی آکادمی AVPR» (`/shop/avpr-academy/`)؛ همهٔ محصولات: `/shop/products/`.

## 2026-11-28 — شبکه‌های اجتماعی، ارتباط با ادمین، صفحهٔ تبلیغ در فاخته
- تلگرام/اینستاگرام/بله از «تنظیمات پوسته ← شبکه‌های اجتماعی» (دیتابیس، با آپدیت پوسته نمی‌پرد). ایتا، آپارات، گپ خالی شدند.
- لینکدین و دکمه‌های «پیام در بله / پیام در تلگرام» ادمین: افزونهٔ AVPR Site Kit 1.3.0 (JS در فوتر). نشانی‌ها در «تنظیمات ← عمومی ← راه‌های ارتباطی AVPR». شورت‌کد [avpr_admin_contact].
- برگهٔ «تماس با ما» (id 2): بلوک HTML بالای فرم تماس.
- برگهٔ «تبلیغ در فاخته» /faakhte-ads/ (id 1988): بلوک HTML، استایل از Site Kit (فقط روی همین برگه).
- اپ فاخته: لینک «جای تبلیغ شما» به /faakhte-ads/ — بستهٔ زندهٔ 1.6.6 (افزونهٔ فاخته ← اپ) و وب‌اپ 1.0.1.
- فوتر: ستون شبکه‌های اجتماعی (عنوان، آیکون‌ها، اینماد، دکمه‌های ادمین) چپ‌چین با CSS در Site Kit. دکمه‌ها در هاور فقط رنگ عوض می‌کنند. اگر تصویر اینماد بارگذاری نشود (مثلاً با VPN)، Site Kit به‌جایش دکمهٔ «نماد اعتماد الکترونیکی» با همان لینک اینماد نشان می‌دهد. کد اینماد خودش در footer.php پوسته است.
- فوتر چهارستونه (Site Kit، بخش 7): درباره+اینماد | دسترسی سریع (فهرست «دسترسی سریع 2») | پیوندهای مفید (فهرست «پیوندهای مفید فوتر» در جایگاه avpr_useful؛ اگر خالی باشد فهرست پیش‌فرض داخل افزونه) | شبکه‌ها+ادمین. با JS ستون‌های پوسته را جابه‌جا می‌کند، footer.php دست نخورده. چپ‌چین قبلی حذف شد.

## 2026-12-03 — فروشگاه: درگاه مستقیم بانک سامان (سپ)
- افزونهٔ AVPR SEP Gateway 1.0.0 (wordpress/shop/avpr-sep-gateway). شناسه avpr_sep، ترمینال در تنظیمات درگاه. Callback: https://avpr.ir/shop/?wc-api=avpr_sep
- توکن → فرم POST به OnlinePG → بازگشت → VerifyTransaction؛ تطبیق ResNum/Token/مبلغ (ریال = تومان×۱۰)، جلوگیری از RefNum تکراری. سفارش فایلی → completed (avpr_c2c_final_status).
- آزمایش: توکن گرفته شد، صفحهٔ سپ با پذیرنده «تقویم هوانوردی فاخته» باز شد، انصراف → بازگشت درست با پیام. سفارش آزمایشی 15682 به زباله رفت.

## 2026-12-03 — فروشگاه: ظاهر مینیمال (طرح بوم Claude)
- افزونهٔ AVPR Shop UI 1.0.3 (wordpress/shop/avpr-shop-ui): CSS سراسری، کارت‌های انتخاب نسخه (PDF پیش‌فرض) + نوار ثابت خرید موبایل، عنوان کوتاه محصول (متا _avpr_short، جعبهٔ «عنوان کوتاه» در ویرایش محصول)، شورت‌کدهای [avpr_home] و [avpr_academy]، مراحل/یادداشت فایل/آیکون‌های پرداخت در تسویه، سپ اول و پیش‌فرض.
- صفحهٔ اول (15590) = [avpr_slider] + [avpr_home]؛ صفحهٔ جزوه‌ها (15655) = [avpr_academy]. محتوای قبلی در بازنگری‌های برگه.
- پس‌زمینهٔ اسلایدها #1F3563. لوگوی بانک سامان: رسانهٔ saman-bank-logo (CC0، zegond/logos-per-banks).
- فونت فرهنگ: avpr-shop-home 1.3.0.
- غیرفعال‌کردن AVPR Shop UI ظاهر قبلی را برمی‌گرداند (به‌جز محتوای دو برگه).
- 2026-12-03 (ادامه): Shop UI 1.1.0 — هاور/فعال منوها، ارقام فارسی قیمت (فیلتر wc_price)، نماد اینماد بالای کپی‌رایت فوتر (با جایگزین متنی)، فقط آیکون+تعداد برای سبد هدر.
- سربرگ‌ساز: هدر پیش‌فرض بازسازی شد (برگر «منو/دسته‌بندی‌ها» با فهرست 129 «دسته‌بندی‌های فروشگاه»، لوگو 15571، سبد؛ دسکتاپ column8/9/10، موبایل column_mobile2/3/4). قالب ذخیره: درخت تودرتو، عنصرهای برگ بدون content، پارامتر select→options. ساختار تخت (content = آرایهٔ id) برگ‌ها را پاک می‌کند — استفاده نکن.
- زبانهٔ «حمل و نقل و تحویل»: گزینهٔ پوسته additional_tab به حالت text با متن فارسی.
- عنوان محصولات با ارقام فارسی؛ نسخه‌های چاپی موجود (بدون پیش‌خرید).

## 2026-12-03 — امنیت: AVPR Guard 1.0.2 (هر دو سایت)
- ورود: https://avpr.ir/avpr-gate/ و https://avpr.ir/shop/avpr-gate/ — wp-login.php و wp-admin برای مهمان 404.
- محدودیت ورود (۵ خطا = ۱۵ دقیقه)، XML-RPC بسته، شمارش کاربران بسته (?author و /wp/v2/users برای مهمان)، هدرهای امنیتی، حذف generator/نسخه.
- پنهان‌سازی مسیرها: بافر خروجی صفحه‌ها wp-content/wp-includes/admin-ajax را به /assets/(media|t|x|f|core|ajax) تبدیل می‌کند؛ بلوک «AVPR Guard» در ابتدای .htaccess هر سایت آن‌ها را برمی‌گرداند. نشانی‌های قدیمی هم کار می‌کنند. تنظیمات ← AVPR Guard برای روشن/خاموش.
- اضطراری: تغییر نام پوشهٔ wp-content/plugins/avpr-guard (بلوک .htaccess بی‌خطر باقی می‌ماند).
- Guard 1.1.0: صفحهٔ ۴۰۴ اختصاصی (هواپیما روی مسیر، جست‌وجو، پیوندها) برای همهٔ نشانی‌های ناموجود هر دو سایت؛ wp-login.php برای همه ۴۰۴.

## 2026-12-06 — Shop account menu and customer panel
- **avpr-otp 1.0.2** (shop + main 1.0.0 as relay): SMS login box on /my-account (id `avpr-otp`) and checkout. New accounts get meta `avpr_otp_nopass`.
- **avpr-account 1.0.3** (shop, new plugin):
  - Header: avatar button inserted (JS, from `<template id="avpr-acc-tpl">`) before every `.whb-header .wd-header-cart`; click dropdown. Guest: OTP login, email login (#login), register (#register). Logged-in: dashboard, orders (count), files (count), account details, addresses, «تنظیمات و امنیت», logout.
  - Cart icon restyled to a bag mask icon in a 44px circle with red count badge (`.avpr-zero` hides it at 0).
  - Menu item «حساب کاربری» (id 15595) removed from menu 125.
  - My account: menu labels/order + mask icons, profile card, own `dashboard.php` and `downloads.php` templates (via `wc_get_template`), downloads table columns (file, purchase date + order link, download button), new endpoint `avpr-settings` (SMS mobile, set/change password, log out other devices). Password fieldset hidden on edit-account.
  - Jalali dates via `date_i18n` filter, only inside the account navigation/content.
- Admin account (id 4) test names «تست سفارش» cleared.
- **avpr-account 1.1.4** design layer: navy title band with dotted flight-path motif for every WoodMart page title (gold current breadcrumb), white card shell for account sidebar/content, navy profile header, dashboard hero with actions, tinted stat cards, address cards, form inputs, mobile account nav as horizontal chips.
- Download limit of all 6 downloadable variations set to unlimited (-1).
- **avpr-shop-design 1.0.2** (shop, new plugin, CSS-only design layer, future page redesigns go here): checkout as two white cards (buyer details with numbered sections / order summary with navy header), white step bar with numbered circles (done step = green check), coupon bar card, larger pay button. Checkout headings relabelled via gettext (اطلاعات خریدار / توضیحات (اختیاری) / خلاصهٔ سفارش). Global fix keeps the header cart count badge visible.
- **avpr-faakhte-link 1.0.0** (shop, new): on `woocommerce_payment_complete` / `order_status_completed` for product 15589 sends signed POST to `https://avpr.ir/wp-json/faakhte/v1/shop/grant` (HMAC-SHA256 of raw body, key read from `/home/avprinn/domains/avpr.ir/faakhte-shop.key`, never stored/printed). days = 365 × qty; phone = `avpr_mobile` then billing phone. Refund → `"action":"revoke"`. Status in order meta `_faakhte_grant_status` + order notes; order action «فاخته: ارسال دوبارهٔ اشتراک به اپ». Message on thank-you, order view and customer emails; checkout phone label/description for this product. Plugins page shows whether the key is readable.
- **avpr-shop-ui 1.2.2**: checkout note differs for subscription-only / mixed / files-only carts.

## 2026-12-06 — Faakhte premium hidden, app download page
- Shop: product 15589 (premium subscription) set to **draft** (data kept; republish to re-enable; price 200,000). Page 15653 «تقویم و اپلیکیشن فاخته»: premium button → «دانلود رایگان اپ فاخته» (avpr.ir/faakhte-app/), products shortcode only 15588, premium FAQ removed. avpr-shop-ui 1.2.3 shows a free-app card on the shop home when 15589 isn't published.
- Main site **avpr-site-kit 1.4.1** section 9: shortcode `[avpr_faakhte_app]` on page 2292 (/faakhte-app/): hero with 4 buttons (Bazaar, Myket, direct APK = newest `faakhte/Faakhte-*.apk` unless overridden, web app /faakhte/), screenshots (shop uploads), features, FAQ. Navy strip with the same 4 buttons inserted after `header.header__comfort` on every page except /faakhte-app/. Links editable in Settings → General (`avpr_faakhte_bazaar`, `avpr_faakhte_myket`, `avpr_faakhte_apk`).
- **avpr-site-kit 1.5.0**: download buttons use the official Bazaar / Myket / Android logos (`avpr-site-kit/img/*.svg`, viewBoxes cropped); Myket shows «به‌زودی در مایکت» (disabled) while `avpr_faakhte_myket` is empty — paste the Myket URL in Settings → General when the app is approved. Screenshots now v2 shots bundled in `img/app-*.jpg` (today, aviation, airports, weather, month, shift, world clock, air quality).

## 2026-12-10 — Faakhte premium back, 3-month
- Shop product 15589 republished as «نسخهٔ ویژهٔ فاخته، اشتراک سه‌ماهه», 1,299,000 toman. Page 15653 got the premium button, product card and two premium FAQs back.
- **avpr-shop-design 1.1.1**: premium product page in the «فاخته — سیستم طراحی» design system (Abar font bundled in `fonts/`, surface #F2F2F7, navy radial hero with red «ویژه» tag, gradient check list, blue→green buy button, activation note).
- **avpr-faakhte-link 1.1.0**: `AVPR_FL_DAYS = 90` per unit.
- **avpr-site-kit 1.6.0**: Tools → «فایل APK فاخته» uploads an APK into /faakhte/ (newest version wins on the download button); option `avpr_faakhte_bazaar_old` shows «نسخهٔ کافه‌بازار هنوز به‌روز نشده» on the download page, a «قدیمی» badge on Bazaar and «جدیدترین» on direct download.
- **v3 promo images (10 Dec)**: download page (site kit 1.7.0) shows 4 portrait promos (today, flight info, unit tools, prayer times) and a navy «نسخهٔ ویژهٔ فاخته» section with 4 premium promos (pilot logbook, book view/PDF, GPS timer, engineering logbook + Form 1) and a buy button. Shop product 15589 images: media 15736 (lb, main), 15737 (book), 15738 (gps), 15740 (eng); square sources in `wordpress/shop/media/`. Premium feature list and short description updated to match (shop-design 1.1.3).

## 2026-12-11 — Shop moves to the Faakhte app design system
- Palette swap in avpr-shop-ui 1.3.1 / avpr-account 1.2.0 / avpr-shop-design: cream/sand/old navy → surface #F2F2F7, persian blue #1A37B8, green #2FAFB8, red #A3164A, navy radial hero gradient.
- avpr-shop-home 1.4.0 slider: slide meta `_avpr_slide_link2`, `_avpr_slide_button2`, `_avpr_slide_dark` (white text), bg accepts gradients; app-style buttons/dots, floating image on dark slides. Slides: 15759 «فاخته؛ تقویم هوانوردی» (order 0, «تهیهٔ اشتراک ویژه» + «آشنایی با فاخته», image 15748), 15663 booklets (1), 15662 printed calendar (2).
- avpr-shop-design 1.2.1: shop-wide gradient buttons + white product cards; new footer (brand + app card, shop/guide links, social icons, Enamad moved inside) on a navy radial background; Faakhte landing styles (`body.fkx-page`): hero, 8 gradient cards with floating 3D icons, premium block, promo grids, FAQ accordion with rotating plus.
- Page 15653 (/shop/faakhte/) content rebuilt from `wordpress/shop/pages/faakhte.html` (tokens replaced with shop media 15748, 15750–15757).
- Product 15589 main image now «تقویم هوانوردی» square (15749), then 15736/15737/15738/15740.
- (11 Dec) Slider 1.4.1: slides stacked in one grid cell (fixed height, cross-fade). Myket removed everywhere (site kit 1.9.0); direct download first & highlighted, Bazaar marked «قدیمی». Sticky rotating Faakhte ad appended to `aside.l-sidebar` on home + posts.
- Product images replaced with rendered mockups (scripts in `tools/`: book.py open-book 3D render from cover + 2 inner pages, bundle.py, cal.py GrabCut background swap): vols 15763–15767, bundle 15768, calendar 15769–15771; slides 15663/15662 use bundle/calendar mockups. Short title of 15589 = «نسخهٔ ویژهٔ فاخته».
- **avpr-site-kit 1.10.0** (main site): short links `avpr.ir/n/{post_id}` (301 to the permalink; also returned by `wp_get_shortlink`), share card after `.posts_desc` (Telegram share URL, Bale/Instagram via Web Share on mobile or copy+open on desktop, WhatsApp, copy short link with toast), article text #1F1F24, bolder sidebar widgets, comments area as a white card with app-style fields and gradient submit.

## avpr-site-kit 1.11.0 (main site) — balanced home columns, equal category boxes, richer sharing
- Home page: the Faakhte sidebar ad now sits in the narrow left column (`aside.r-sidebar`). A balancer script (desktop ≥992px only) measures the news column and makes both sidebars end at the same line: a sidebar that is too short gets a «بیشتر بخوانید» widget filled from the 40 latest posts (skipping links already in that column); one that is too long has the last items of its text lists hidden (class `avpr-cut`, at least 3 kept). Any remaining gap is spread as padding over the last list's items. Re-runs on load, resize, fonts ready and image loads.
- Category boxes (`.mini_news_card`: ارتباطات بحران، برندینگ و تبلیغات، …): all boxes in a row are the same height; the lead headline is clamped to 2 lines (900 weight) and each list item to 2 lines with a 2-line minimum (400 weight, gray), so rows line up across boxes.
- Weight hierarchy: sidebar headers 900, headline links 600, «پربازدید» card titles 800, view counts/time 400 gray; news column h5 900, summary 400 gray.
- Sharing: `share_data($id)` gives short URL, title, Yoast description (≤190 chars) and large featured image. Telegram/WhatsApp links carry title + summary + short link; copy copies the same text; on mobile Bale/Instagram/Telegram open the phone share sheet with the featured image attached (Web Share API with files) plus the text.
- `/n/{id}`: link-preview bots (TelegramBot, WhatsApp, facebookexternalhit, Twitterbot, LinkedInBot, Bale …) get a small 200 page with og:title/description/image directly; everyone else gets the 301 to the post.

## avpr-site-kit 1.12.0 — fast link previews (Telegram)
- Finding: avpr.ir is reachable from abroad (check-host: EU/US/Asia all OK), but a post page takes 3–5 s and /n/ adds a 301 (~2 s), too slow for Telegram's preview fetch. ISNA uses the same og tags; it is simply fast.
- Each published post gets a tiny static page `/og/{id}.html` (og:title, description, medium_large image, JS redirect for humans), written on save and back-filled once on admin_init (option `avpr_og_v`=2).
- `.htaccess` (block `AVPR-OG`, prepended before WordPress; backup `.htaccess.avpr-bak`): preview bots' UA on `/n/{id}` → static file, no PHP. `?ogtest=1` forces it for testing. Measured 0.24 s vs 3.5 s.

## avpr-site-kit 1.13.x — AVPR TV, videos and photo stories (2026-12-20)
- **AVPR TV**: category `avpr-tv` (owner's own programmes only) and page `/avpr-tv/` with `[avpr_tv]` (red hero, three programme tiles گفت‌وگو/مصاحبه/آموزش, grid of the category's posts with play badge, "به‌زودی" card when empty). Red strip `.tv-strip` inserted right under the Faakhte strip on every page except /avpr-tv/.
- `[avpr_video src title credit source source_url poster]`: Aparat `/v/<hash>` → official Aparat iframe; YouTube → youtube-nocookie; anything else → `<video>`. Credit line under the player.
- `[avpr_gallery title=""]` with one line per slide `url|caption|photographer|source|link`: scroll-snap slideshow with arrows, dots, counter, caption and credit per slide. Planespotters thumbnails (`plnspttrs.net`) stay hotlinked, shown small with a link back. On save, raw GitHub image URLs are sideloaded into the media library and replaced (`gal_sideload`). Lines are split with a /u regex (\R without /u broke Persian bytes).
- tools/add_item.py: new `gallery`, `gallery_title`, `video`, `media_after` fields; gallery photos use standard Wikimedia thumbnail widths (1280, or 960 for smaller originals) because originals/non-standard sizes get HTTP 429.
- Daily content task updated: +1 photo story per day (261), +1 official video when available (107), profiles in چهره‌ها 3×/week, no appointment news in چهره‌ها, never post into AVPR TV.
- First items: #2768 photo story «۷۴۷SPهای هما در قاب عکاسان», #2776 video «نشان شصت‌سالگی هما روی بدنهٔ ایرباس A330».

## 2026-12-20 (later) — AVPR TV moved to its own plugin, banners, slider rule, videos
- New plugin **avpr-tv-banners 1.0.0** («AVPR TV و بنرهای بالای سایت»): `[avpr_tv]` page and the header banners. Settings: نمایش ← بنرهای بالای سایت (option `avpr_banners`): slots `tv` (own image replaces the default red strip), `b1`, `b2`; each with desktop/mobile image, link, alt, new tab. Inserted after `.fka-strip`. Site kit 1.14+ no longer has TV code.
- Site kit 1.14.1: Planespotters slides fill the frame over a blurred copy. 1.15.x: `slider_filter` removes posts of ویدیو=262 from the theme's home slider query (cats 267,264,265,107 in theme file inc/theme/index/slider.php).
- add_item.py: video items get category 262 and slider=false automatically.
- Posts: #2776 moved to [262,265,55]; #2768 got 4 Planespotters slides (EP-IAA…IAD); new video posts #2786 (روز زن «هر پرواز قصهٔ همهٔ ماست»), #2787 (بازدید رسانهٔ ملی), #2788 (گفت‌وگوی مدیرعامل در روز هوانوردی) created directly via REST with existing media 2184/2755/2583.

## 2026-12-27 — Faakhte made free (reversible)
- New plugin **avpr-faakhte-free 1.1.2** («فاخته رایگان (بدون اشتراک)»), active on the main site and the shop.
  - Main site: saves the current `faakhte_locks` in `avpr_free_locks_saved`, sets `faakhte_locks` to [] and calls `faakhte_publish()` (content.json «locks»: []); every 10 min sets `premium_until='2100-01-01 00:00:00'` on `wp_faakhte_users` rows without active premium (6 at start); REST responses of /faakhte/v1/ with a non-premium `user` are patched. Deactivating reverts: those exact dates → NULL, locks restored, republished.
  - Both sites (front end): hides `.fka-prem,.fkg-org,.fkx-prem,.fkx-orgs,.fkp-band`, removes FAQ items and buttons about «نسخهٔ ویژه / اشتراک», «ویژه» pills; adds a «برای ابزارهای تخصصی باید اشتراک بخرم؟ نه» FAQ on /faakhte-app/; product URLs faakhte-(app-premium|premium|org|team) redirect to https://avpr.ir/faakhte-app/.
- Shop: products 15785 (faakhte-premium) and 15806 (faakhte-org) set to draft (15589/15776/15777 were already drafts). Slide 15759: badge «رایگان», button «دانلود رایگان اپ» → https://avpr.ir/faakhte-app/.
- Site kit 1.16.0: sidebar ad button «نسخهٔ ویژه» → «نسخهٔ وب»; its own app-page premium block/FAQ rewritten (the live /faakhte-app/ page is rendered by avpr-faakhte-page from fakhteh-app).
- To bring paid back: deactivate «فاخته رایگان» on both sites, publish the two products, restore slide 15759 meta.


## 2026-12-30 — پوستهٔ اختصاصی AVPR News (در حال ساخت، نصب نشده)
- سورس: `wordpress/themes/avpr-news/` (زیپ: `wordpress/themes/avpr-news.zip`)، راهنما: `README.fa.md` همان پوشه.
- بدون ionCube؛ با داده‌های FarsiNews سازگار (ACF، فهرست‌ها، ابزارک‌ها، my_framework، اندازهٔ تصاویر).
- Site Kit 1.17.0 (در مخزن، **روی سایت نصب نشده**): با `current_theme_supports('avpr-native')` اصلاح‌های مخصوص FarsiNews را خاموش می‌کند؛ با FarsiNews رفتارش مثل 1.16.0 است.
