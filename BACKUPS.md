# AVPR backups and how to restore

Newest backup is the restore point. "Restore to the last backup" means the newest entry below.

## 2026-12-20 — full backup
- **Main site (avpr.ir)**: Duplicator Lite backup `avprfull20261220` (1.06 GB, built 2026-12-20 21:03 server time; all files under public_html, incl. /shop files, /og/, /faakhte/, plus the main WordPress database). Stored on the server in `public_html/wp-content/duplicator-backups/`; the owner also downloads the archive + installer to her own computer.
- **Shop (avpr.ir/shop)**: separate WordPress with its own database (prefix `wp_`, 70 tables). Duplicator (old Lite UI) backup `avpr_shop_db_20261220` = **database only** (2.77 MB), stored in `shop/wp-content/backups-dup-lite/`. The shop's **files** (617 MB) are inside the main archive above (`public_html/shop/…`). A full shop archive could not be built on this host: DupArchive is capped at 500 MB and ZipArchive timed out (a dead row `avpr_shop_20261220` at 59.8% is left in the shop list; ignore/delete it). Shop Duplicator engine left on DupArchive as before.
- Both sets were downloaded to the owner's computer (via Internet Download Manager).
- **Code of every AVPR customization**: this repo (`wordpress/…` plugin folders and zips) at commit `814a154` (2026-12-20).

### Restore the main site
1. wp-admin (https://avpr.ir/avpr-gate/) → Duplicator → Backups → `avprfull20261220` → **Restore** (Lite restores in place on the same site).
2. If wp-admin is broken: upload `installer.php` + the archive `.zip` to public_html via DirectAdmin File Manager, open https://avpr.ir/installer.php, choose "Restore backup" / overwrite, use the existing database credentials from wp-config.php.
3. After restore: log in, Settings → Permalinks → Save (rewrites `.htaccess`); check `.htaccess` still starts with the `AVPR-OG` block (site kit re-adds it when option `avpr_og_v` is deleted).

### Restore the shop
1. Restore the shop files: take `public_html/shop/` from the main archive (unzip locally, upload via DirectAdmin File Manager) — or restore the whole main backup, which brings them back too.
2. Restore the shop database: shop wp-admin (https://avpr.ir/shop/avpr-gate/) → Duplicator → Import / Restore with `avpr_shop_db_20261220` (installer + archive), or import its `database.sql` (inside the archive under `dup-installer/`) in phpMyAdmin into the shop database after emptying it.

### Restore only the customizations
Re-install the plugin zips from this repo at that commit via Plugins → Add New → Upload (overwrite). THEME-CUSTOMIZATIONS.md lists every change, page id and media id.
