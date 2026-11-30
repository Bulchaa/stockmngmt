# 🎬 Episode 04 — Groups & Permissions: Who Can Do What

| | |
|---|---|
| **Series** | Yero Printing OMS — Video User Manual |
| **Runtime target** | 7 minutes |
| **Audience** | Owner / Administrator only |
| **Prerequisite videos** | Episode 03 — Users |
| **Login used** | Admin |
| **Demo data needed** | Keep two demo users: Selam (Counter Sales) and Dawit (Production) to demonstrate limited menus |

## What this lesson teaches

- What a "permission" is, in plain words
- Creating a new Group (job role) with a grid of tick-boxes
- The three standard roles for this shop (Administrator / Counter Sales / Production)
- Editing a group when duties change
- Why the Administrator user can never be locked out

---

## SCRIPT

### Scene 0 — Intro card · 0:00 – 0:15

**SAY**
> "Every shop has a rule: the cashier does not count the bank, the printer does not
> change the prices. In this video, you will turn those rules into the system, using
> Groups and Permissions. Let's begin."

**OVERLAY** `04 · Groups & Permissions — rules made real`

---

### Scene 1 — The idea: permission (0:15 – 1:05)

**SCREEN** — Dashboard. No clicks yet — use a simple drawn diagram (editor card): 👤 User → 🧩 Group → ☑️ Permissions

**SAY**
> "Three words explain everything. A User is a person. A Permission is one small
> allowed action — for example: 'can create an order'. And a Group is a bag of
> permissions with a job name on it — like 'Counter Sales'.
> You give a user a group, and the group carries the permissions.
> When the shop's rules change, you change the bag once — and every person holding
> that bag changes with it. That is the beauty of groups."

**OVERLAY** `User → Group → Permissions`

**TIP**
> "If you remember one sentence: users change often, groups rarely."

---

### Scene 2 — Meeting the permission grid · 1:05 – 2:00

**SCREEN** — Click **Groups → Add Group**. The Add Group page with the grid.

**DO** — Slowly scroll down the permission grid. Zoom into the first rows.

**SAY**
> "Click Groups in the left menu, then Add Group. On this page, two things.
> At the top: Group Name — the bag's label. Below: a big grid.
>
> Down the left side, the modules of the system: Users, Customers, Groups, Brands,
> Category, Stores, Attributes, Products, Orders, Reports, and so on.
> Across the top, four columns: Create, Update, View, Delete.
> Create means 'can add new'. View means 'can look at the list'. Update means
> 'can change something'. Delete means 'can remove'. Each small square is one
> permission. Tick a square: that role may do that action. Leave it empty: they cannot."

**OVERLAY** `Tick = allowed · Empty = not allowed`

---

### Scene 3 — Creating "Counter Sales" · 2:00 – 3:30

**SCREEN** — Add Group form.

**DO** — Type "Counter Sales" in Group Name. Then tick, row by row, pausing to explain each:
- Customers: **Create ✓ View ✓**
- Products: **View ✓**
- Orders: **Create ✓ View ✓ Update ✓**
- Reports: **View ✓**
- Profile: **View ✓**

**SAY**
> "Let's build a real role: Counter Sales — the person who meets the customer.
> Group Name: Counter Sales.
>
> In the Customers row, I tick Create and View. Why View? So they can find a
> returning customer. Why Create? So they can register a new one.
> Products: tick View only. The counter must see the items and prices — but not change
> them. A wrong price on a product affects the whole shop.
> Now the Orders row — the heart of their job. Tick Create, View and Update.
> Create: take a new order. View: find the history. Update: correct a mistake on an
> order. And delete? No. Deleting an order erases the record of a real customer's
> money — that stays with the owner only.
> Reports: View — so they can check a sale they just made.
> Profile: View — so they can see their own page.
>
> Everything else stays empty. That is permission by design: start from nothing,
> add only what the job truly needs. You can always add more later."

**OVERLAY** `Start from nothing — add only what the job needs`

---

### Scene 4 — Saving and testing the new role · 3:30 – 4:30

**SCREEN** — Save → back to Manage Groups → open Users → Add User (or edit Selam) and choose the group.

**DO** — Click **Save Changes**. Show the group in Manage Groups list. Then open Selam's user (from Episode 03 demo) and point to her Groups dropdown = Counter Sales.

**SAY**
> "Click Save Changes. Our bag of permissions is created.
> Now we hand it to a person: in Users, open a user — or create a new one like in the
> previous video — and choose Counter Sales in the Groups box. Save.
> And look at the difference: when Selam signs in, her left menu is short. No Users,
> no Groups, no Configuration. The system is not hiding things from her — it simply
> does not show what she may not use. Clean screens are safer screens for busy staff."

**OVERLAY** `Less on screen = fewer mistakes under pressure`

---

### Scene 5 — The two other standard roles · 4:30 – 5:40

**SCREEN** — Manage Groups list showing: Administrator (existing), Counter Sales, and now "Production".

**DO** — Create "Production" with: Orders View + Update; Products View; Profile View. Save. Then show the three groups.

**SAY**
> "For this shop, three roles are usually enough.
> Administrator — the owner. Everything ticked. This role includes the first user of
> the system, and it is the only role that can see the Dashboard totals and this
> Groups page at all.
> Counter Sales — what we just made.
> Production — the print room. They need: Orders View, to see today's jobs, and Orders
> Update, to move each job through the process — we will see that in a later video.
> Products View, so they can check the material. And Profile View for their own page.
> Notice what Production does NOT get: no Delete anywhere, no money reports,
> no configuration."

**OVERLAY** `Administrator · Counter Sales · Production`

---

### Scene 6 — Editing a group + the safety net · 5:40 – 6:40

**SCREEN** — Groups → Manage Groups → pencil on "Production" → change something small (tick Reports View, then untick it back) → Save.

**SAY**
> "Rules change. Suppose the production team should now also print reports.
> Manage Groups, click the pencil on the group, tick the new permission, save.
> Everyone in that group has the new power immediately — no need to edit each user.
>
> One last protection to understand. Try to remove a group that people still belong
> to — the system will stop you, saying 'Group exists in the users'. It protects you
> from leaving someone without permissions.
> And the Administrator user itself: the system always keeps its full power.
> You cannot lock yourself out of your own shop."

**OVERLAY** `The system protects you from lock-outs 🔒`

**DO** — Show the pencil/edit briefly. (If you delete a group in the demo, recreate it before the next take.)

---

### Scene 7 — Outro card · 6:40 – 7:00

**SAY**
> "Now you understand the three words: users, permissions, groups — and the four
> actions: create, view, update, delete.
> Practice: invent a role called 'Accountant' — decide honestly: what should they
> see, and what should they never touch? Build it and hand it to a test user.
> Next video, we meet the customers: the walk-in guest, and the government office.
> Thank you for watching."

**OVERLAY** `Practice: build an "Accountant" role ▶`

---

## Production notes for the editor

- The permission grid is the visual star: use a slow vertical pan + zoom so grid rows are readable on a phone screen.
- When ticking boxes, add a soft "tick" sound each time; it makes the rhythm satisfying and clear.
- Scene 1 diagram card: simple arrows User→Group→Permissions; keep max 5 s.
- Avoid discussing real staff names; demo names only (Selam, Dawit).

## Common questions viewers will ask

1. **"A user says they can't open a page I thought they had."** → Their group is missing the View permission for that module — edit the group and tick it.
2. **"Can I make a second administrator?"** → Yes: copy all permissions into a new group, but the built-in Administrator user itself keeps full power — treat its password like the shop keys.
3. **"I ticked a permission but the user still sees the old menu."** → Ask them to sign out and sign in again, so the new menu loads.
