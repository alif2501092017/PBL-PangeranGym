---
version: 1
slug: "admin-dashboard-php"
primary_target: "admin/dashboard.php"
related_targets: ["includes/header_admin.php"]
---

Scope: Redesign only the admin dashboard shell and first viewport.
Mode: Operate
Audience: Admin and kasir managing members and payments.
Job: Identify priorities, verify pending payments, review expiring memberships, and open operational records quickly.
Proof: Existing PHP data for member totals, active members, pending payments, expiring memberships, and recent transactions.
Constraints: Preserve all PHP logic, SQL, authentication, sessions, roles, database structure, features, and project paths. PHP copy may stay unchanged unless a UI label is visibly ambiguous.

## Direction contract

**THESIS:** The Pangeran Gym admin dashboard is a monochrome operations desk where red is reserved for urgent action and risk, and no decorative page furniture competes with staff decisions.

**OWN-WORLD:** A restrained black, white, and graphite shell with thin structural rules, compact controls, clear type hierarchy, and a single red signal for pending or critical items.

**STORY:** Staff arrive, see operational totals and the most urgent due or verification workload, then move directly to the payment table or member records.

**FIRST VIEWPORT:** A compact dark top bar; a full-width work heading with two text-defined actions; a dense four-part status strip with thin dividers instead of decorative cards; and a recent-transactions table occupying the main work area.

**FORM:** Dense operational sheet with a persistent rule-based hierarchy and direct state badges. seed: none (pinned) because the brief explicitly fixes the black/white/red professional gym dashboard direction.

**FINISH:** `"unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance"`
