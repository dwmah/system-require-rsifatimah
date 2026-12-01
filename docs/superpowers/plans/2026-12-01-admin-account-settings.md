# Admin Account Settings Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Add one account-settings page where admin and superadmin can update name, login email, and password.

**Architecture:** Add a small authenticated admin controller and two named routes inside the existing admin route group. Keep role and account status immutable from this page. Render one Blade page using the existing admin layout and UI button component.

**Tech Stack:** Laravel 13, PHP 8.3, PHPUnit, Blade, Tailwind CSS v4.

**Spec:** User-approved option 1 from conversation: one account-settings page for admin and superadmin.

## Global Constraints

- Apply changes only in current isolated worktree.
- Email is the login username and must remain globally unique.
- Password must be at least 8 characters; admin and superadmin need no applicant complexity regex.
- Do not change role, active status, or another user account.
- Regenerate session after a successful update.
- Preserve existing RSI admin visual language.

## Review Focus

- Duplicate email keeps the current account unchanged and shows validation.
- Empty password fields leave the current password unchanged.
- Password confirmation mismatch rejects only password update.
- Applicant and guest users cannot access admin settings.

---

### Task 1: Account settings behavior

**Files:**
- Create: `app/Http/Controllers/Admin/AdminSettingsController.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/AdminAccountSettingsTest.php`

- [ ] Write failing tests for settings access, profile update, password update, duplicate email, and authorization.
- [ ] Run the focused test and confirm failure because routes are missing.
- [ ] Add controller methods `edit(): View` and `update(Request $request): RedirectResponse`.
- [ ] Add named routes `admin.settings.edit` and `admin.settings.update` inside `auth` + `admin` middleware group.
- [ ] Validate name, unique email ignoring current user, and optional confirmed password with minimum 8 characters.
- [ ] Update only submitted account fields, regenerate session, and redirect with success message.
- [ ] Run focused tests and confirm pass.
- [ ] Run Pint on changed PHP files.

### Task 2: Settings interface and navigation

**Files:**
- Create: `resources/views/admin/settings.blade.php`
- Modify: `resources/views/components/layouts/admin.blade.php`

- [ ] Add a profile dropdown link to `admin.settings.edit`.
- [ ] Render current name and email fields plus separate optional password fields.
- [ ] Add visible labels, inline validation errors, accessible heading, and mobile-safe layout.
- [ ] Use existing admin layout and `<x-ui.button>` component.
- [ ] Run build and focused feature tests.

### Task 3: Final verification

- [ ] Run focused settings tests.
- [ ] Run all related role and account-management tests.
- [ ] Run `npm run build`.
- [ ] Run `git diff --check`.
- [ ] Run UI detector on changed views.
- [ ] Commit with `feat: add admin account settings`.
