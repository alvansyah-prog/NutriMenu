# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

NutriMenu — a Laravel 10 / PHP 8.1 web app for a clinical nutrition physician (dokter spesialis gizi) to plan patient meal menus using the Indonesian DBMP food-exchange system (Daftar Bahan Makanan Penukar). It replaces a manual Excel + typed-handout workflow. Runs offline on a single Laragon (Apache/MySQL) install — no external services, no JS build step for the app itself (Blade + vanilla JS, inline `<style>`; Vite/`resources/js`/`resources/css` exist from the Laravel skeleton but are unused by the app UI).

The original spec lives in `PROMPT_NUTRIMENU.md` — read it for the full business-domain rationale (DBMP exchange groups, BMI/BBI/BB-adjusted formulas, print-sheet generation logic) if working on menu-planning, master-data, or print-output features. The app has since grown well past that spec (roles/permissions, food recall, TKPI food-composition table, diagnosis-based nutrient targets, diet modifications, stress factors) — treat the current code as authoritative over the prompt where they diverge.

`PANDUAN_INSTALASI.md` / `PANDUAN_PENGGUNAAN_NutriMenu.html` are end-user (non-technical) install/usage guides in Indonesian, written for deploying this to a doctor's laptop via Laragon — not developer docs.

## Commands

```
composer install              # PHP deps
php artisan key:generate      # once, after copying .env.example -> .env
php artisan migrate --seed    # run migrations + seeders (DB must exist, named per .env DB_DATABASE)
php artisan serve             # dev server, or just use Laragon's Apache vhost

php artisan test               # full test suite (or: vendor/bin/phpunit)
php artisan test --filter=Foo  # single test
vendor/bin/pint                 # Laravel Pint code style fixer (dev dependency, no repo-specific config file)
```

There is no `npm run dev`/`build` step required for the app to function — Vite/axios are present from the Laravel skeleton but the actual UI (Blade views under `resources/views`) ships hand-written inline CSS/JS, per a hard project constraint (see Constraints below).

**Test DB caveat:** `phpunit.xml` sets `APP_ENV=testing` but leaves `DB_CONNECTION`/`DB_DATABASE` commented out (no sqlite override), so tests inherit `.env`'s real MySQL `nutrimenu` database unless you export different `DB_*` env vars first. Confirm the effective DB before running tests that touch persistence. `tests/Feature` and `tests/Unit` currently only contain the Laravel-default example tests — there is no real test coverage of app behavior yet.

## Architecture

**Auth & authorization.** Login is username+password (not email — `LoginController` looks up `User::where('username', ...)`, see `app/Http/Controllers/Auth/LoginController.php`). Only one active session per user is allowed: on login, all existing `sessions` rows for that user are deleted, silently kicking other devices. Roles are DB-driven (`roles` table, `Role` model, `permissions` cast to array of `modul => bool`). `User::isAdmin()` checks `role->is_protected` (a hardcoded "Admin" role bypasses all module permission checks); `User::hasAccess($modul)` checks admin-or-permission. Two route-level middlewares enforce this: `permission:<modul>` (`EnsureHasPermission`) gates most route groups, `admin` (`EnsureIsAdmin`) gates User/Role management exclusively — custom roles can never manage users or roles regardless of permissions granted.

**Config-driven master data.** Most simple CRUD ("Master Data") resources — Golongan, Bahan, Bahan Makanan Umum, TKPI, Waktu Makan, Standar Kalori, Edukasi, Ide Masakan, Kategori Diagnosis Gizi, Modifikasi Diet, Faktor Stres — are **not** individual controllers. They're declared as entries in `config/nutrimenu.php` (`master.<slug>`: model class, fields with types/validation hints, column list, `order_by`) and served generically by `MasterController` (`index`/`store`/`update`/`destroy`/`toggle`/`reorder`) via `master/{slug}/...` routes, rendered by the single `resources/views/master/index.blade.php`. To add a new master-data type, add a config entry — don't write a new controller. Field `type` (`text`/`number`/`select`/`select_nullable`/`multiselect`/`datalist`/`textarea`) drives both validation rules (`MasterController::rulesFor`) and dropdown population (`MasterController::resolveOptions`, hardcoded per field `key` for relational lookups).

Template Porsi (portion templates) and Pengaturan (settings incl. lokasi praktik / BMI kategori sub-resources) are master-data-shaped but have their own dedicated controllers (`TemplatePorsiController`, `PengaturanController`) because their forms/logic diverge from the generic pattern.

**Core domain models** (`app/Models`):
- `Pasien` — patient. Accessors compute `bmi`, `bmi_kategori` (via `BmiKategori::kategoriUntuk`, itself DB-configurable ranges), `bb_ideal` (Broca formula, sex-specific factor), `bb_adjusted`, `energi_basal` (Harris-Benedict BEE, uses actual BB per formula convention). Belongs-to-many `KategoriDiagnosisGizi` and `ModifikasiDiet` (diagnosis-driven nutrient targets and dietary restrictions, both pivot tables).
- `Golongan` — DBMP exchange group (e.g. "Gol I — Karbohidrat"), holds per-1-portion E/P/L/Karbo values — the nutritional "unit price" everything else multiplies against.
- `Bahan` — a food item within a `Golongan`; `urtScaled($porsi)`/`gramScaled($porsi)` scale gram/URT (household measure) by portion count for the printed sheet, including pretty fraction formatting (`formatPecahan`: ¼ ½ ⅓ etc). `cocokUntukWaktu()`/`cocokUntukModifikasiDiet()` filter which foods are eligible for a given meal slot / patient's dietary restrictions.
- `Perencanaan` — a saved meal plan for one patient/date. `slots` (json) is a **snapshot** of `waktu_makans` at creation time (so later edits to WaktuMakan master data don't retroactively alter old plans); `porsi` (json) is `{golongan_id: {slot_index: jumlah_porsi}}`; `bahan_pilihan` (json) is `{slot_index: {golongan_id: [bahan_id,...]}}` and is seeded once at plan creation from `BahanMakananUmum` defaults (`seedBahanPilihanDariMasterUmum`) then never auto-overwritten, so user edits persist. `hitungAktual()` recomputes actual E/P/L/Karbo totals (overall, per-slot, per-golongan) from current `Golongan` values against stored `porsi` — this is the live "Total vs Target" calculation engine; note %protein/%lemak are derived from actual total energy (not target), %karbo is the remainder, matching the doctor's Excel worksheet convention.
- `KategoriDiagnosisGizi` — per-diagnosis nutrient target formulas (energy/protein per kgBB with basis `aktual`/`ideal`/`adjusted`, fat/carb % ranges, fluid mL/kgBB) driving the wizard's auto-suggested targets.
- `WaktuMakan` — meal time slot; `tipe` (`utama`/`selingan`) controls print-sheet layout (main meals grouped by category, selingan/snacks merged into one list).

**Print output** (`PerencanaanController@cetak`, `resources/views/perencanaan/cetak.blade.php`) is plain HTML with print CSS (`@page`, `break-inside: avoid`) — no PDF library; the doctor prints via browser Ctrl+P. Per hard constraint, no internet-dependent assets (fonts, CDNs).

**Food Recall** (`FoodRecallController`, `FoodRecall`/`FoodRecallItem` models) is a separate feature from Perencanaan for recording what a patient actually ate, cross-referencing `TkpiMakanan` (Tabel Komposisi Pangan Indonesia — a large seeded reference nutrition table, imported via `app/Console/Commands/ImportTkpi.php`) rather than the DBMP golongan system.

## Hard constraints (do not violate)

- No npm/Vite/Tailwind build required for the app UI — CSS/JS must stay inline in Blade, no new frontend build dependency.
- No PDF-generation packages (dompdf etc.) — printed output is HTML+CSS only.
- No hardcoded domain data (exchange groups, foods, nutrition standards, meal slots, education text, doctor identity, practice locations) in views/controllers — everything must be admin-editable via the DB (master data or Pengaturan). New domain-data features should follow this pattern.
- No network calls to external services at runtime (fonts, APIs) — the app must work fully offline on a doctor's local Laragon install.
