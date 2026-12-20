# AVPR backups and how to restore

Newest backup is the restore point. "Restore to the last backup" means the newest entry below.

## 2026-12-20 — full backup
- **Main site (avpr.ir)**: Duplicator Lite backup `avprfull20261220` (1.06 GB, built 2026-12-20 21:03 server time; all files under public_html, incl. /shop files, /og/, /faakhte/, plus the main WordPress database). Stored on the server in `public_html/wp-content/duplicator-backups/`; the owner also downloads the archive + installer to her own computer.
- **Shop (avpr.ir/shop)**: separate WordPress with its own database → see entry below once made.
- **Code of every AVPR customization**: this repo (`wordpress/…` plugin folders and zips) at commit `814a154` (2026-12-20).

### Restore the main site
1. wp-admin (https://avpr.ir/avpr-gate/) → Duplicator → Backups → `avprfull20261220` → **Restore** (Lite restores in place on the same site).
2. If wp-admin is broken: upload `installer.php` + the archive `.zip` to public_html via DirectAdmin File Manager, open https://avpr.ir/installer.php, choose "Restore backup" / overwrite, use the existing database credentials from wp-config.php.
3. After restore: log in, Settings → Permalinks → Save (rewrites `.htaccess`); check `.htaccess` still starts with the `AVPR-OG` block (site kit re-adds it when option `avpr_og_v` is deleted).

### Restore only the customizations
Re-install the plugin zips from this repo at that commit via Plugins → Add New → Upload (overwrite). THEME-CUSTOMIZATIONS.md lists every change, page id and media id.
