# 🎬 Episode 16 — System Configuration: Company, SMS, Bank Accounts, Printer & Paper

| | |
|---|---|
| **Series** | Yero Printing OMS — Video User Manual |
| **Runtime target** | 10 minutes |
| **Audience** | Owner / Administrator ONLY |
| **Prerequisite videos** | 03 (Users), 04 (Groups), 10 (Payments), 14 (SMS Log) |
| **Login used** | Admin |
| **Demo data needed** | Demo company values from the master guide; both payment accounts; demo printer choice |

## What this lesson teaches

- The four tabs and what each one is for
- Company tab: name, charge %, VAT %, address, message, social links, currency
- SMS Settings: enable/disable, token, Send Test SMS
- Payment Accounts: the shop's bank and Telebirr accounts (and the "Default" flag)
- Printer & Paper Size: matching the receipt printer to the till

> **WHY ONLY THE OWNER:** changing these settings changes every order, every receipt
> and every SMS in the shop. They are set once, carefully, and left alone.

---

## SCRIPT

### Scene 0 — Intro card · 0:00 – 0:20

**SAY**
> "Every shop has a room the customers never see: the settings room. The name over
> the door, the phone on the receipt, the accounts money arrives to, the paper the
> receipt is printed on. Set once, trusted for years. This video walks through that
> room with you."

**OVERLAY** `16 · System Configuration — ⚙️ set once, trust for years`

---

### Scene 1 — Opening the settings room · 0:20 – 1:00

**SCREEN** — Left menu → **System Configuration**. The page shows four tabs: **Company · Payment Accounts · Printer · Paper Size**.

**SAY**
> "From the left menu, open System Configuration — near the bottom, with the cog icon.
> Four tabs across the top: Company, Payment Accounts, Printer, and Paper Size.
> In one sentence each: Company is WHO we are; Payment Accounts is WHERE money
> arrives; Printer is WHAT the receipt prints on; Paper Size is HOW big the paper
> is. Four tabs, a coffee's worth of setup, years of service. Let's take them in order."

**OVERLAY** `Who · Where · What · How big`

---

### Scene 2 — Company tab: identity & math · 1:00 – 3:30

**SCREEN** — Company tab: Company Name, Charge Amount (%), VAT (%), Address, Phone, Country, Message (rich text), Website, Facebook, Telegram, TikTok, Currency.

**DO** — Point at each. Slowly highlight Charge Amount and VAT. Open the Currency dropdown and show ETB/Birr and that the list is long. Zoom the Message editor.

**SAY**
> "Tab one: Company. Company Name — as it should appear on receipts and reports,
> with your asterisk meaning required. Take a second and spell it the way it should
> look for years: capitals in the right places. Address, Phone, Country — same idea:
> these lines appear on the customer's receipt, so they should be correct and
> readable.
>
> Now the two numbers with real power. Charge Amount — the service charge percentage,
> the shop's own margin added on top of prices. Written here once, it applies to new
> orders automatically. VAT — the government tax percentage. Both of ours stay at
> zero in this demo so the arithmetic stays easy to follow — your real shop sets its
> true numbers here once, and then never thinks about them again.
>
> Message — a short thank-you that can appear on documents: keep it warm and short.
> Then the links row: Website, Facebook, Telegram, TikTok — social addresses for the
> documents and messages, if your shop uses them.
> And the Currency box: open it… the list of world currencies — find Birr, ETB.
> The symbol follows your money everywhere in the system.
>
> When done, the basement button: Save Company. Nothing saves before that click —
> leaving the page without saving changes nothing."

**OVERLAY** `Charge % & VAT % = set once, applied forever`

**DO** — Change nothing except, if wanted, retype the same message and click **Save Company** to show the confirmation. Revert if changed.

---

### Scene 3 — SMS Settings & the test message · 3:30 – 5:30

**SCREEN** — Company tab, scrolled to "SMS Settings (GeeSMS)".

**DO** — Point at **Enable SMS** (Disabled/Enabled), **GeeSMS API Token**, **Shortcode ID (optional)**. Click **Send Test SMS** → test row appears with phone + prefilled message → type `0911000000` → **Send**. Show either "Sent OK." or explain the error politely.

**SAY**
> "Still inside Company, scroll down a little: SMS Settings. Three pieces, clean
> and simple.
> Enable SMS: Disabled or Enabled — the master switch for every automatic message in
> the system. New shop, or SMS credits run out? Disabled. Everything recorded, nothing
> sent; flip it back when ready.
> GeeSMS API Token: the digital key from the SMS provider — the gentleman who set up
> your SMS account fills this once. It is a long secret string; treat it like a
> password.
> Shortcode ID: only if your provider gave you one.
>
> And here, my favourite button in the whole settings room: Send Test SMS. Press it —
> a small row appears: a phone number box, and already written — 'Test SMS from our
> store…'. Type your own phone number… press Send… and wait a few seconds. If your
> phone buzzes: everything is wired correctly — token, credit, network, all of it.
> If the answer says error, this exact second is the honest moment to fix it — not in
> front of a customer three weeks from now. Run this test whenever messages seem
> quiet."

**OVERLAY** `Send Test SMS = the 30-second health check 📱`

**TIP**
> "Remember to click Save Company after toggling the switch — the test button proves
> the token, the save makes the switch permanent."

---

### Scene 4 — Payment Accounts tab · 5:30 – 7:40

**SCREEN** — Payment Accounts tab (embedded list): Bank / Provider · Account Holder · Account Number · Category · Status · Action; button **Add Payment Account**; add/edit/remove pop-ups.

**DO** — Show the two demo accounts. Click **Add Payment Account** → show the fields (Bank/Provider Name, Account Holder Name, Account Number, Account Type optional, Category Bank Transfer/Telebirr, Default, Status) → **Close** without saving (no changes needed in demo). Then show the **Default** badge on the list, and what happens when you try to set a second default (explain, no need to demo).

**SAY**
> "Tab two: Payment Accounts. These are the shop's own accounts — the pockets where
> money lands. Our two: Commercial Bank of Ethiopia, and Telebirr. Read a line:
> Bank or Provider — who and what it is. Account Holder — whose name stands over the
> account, usually the shop's name. Account Number — copied carefully, digit by
> digit, never from memory. Category — Bank Transfer or Telebirr; this decides where
> the account appears when you record a payment. Status — Active or Inactive.
> And a small word with a big job: Default.
>
> Add Payment Account works exactly like every pop-up we have learned — same ritual.
> In the real world you will do this once per account, ever.
>
> Now the Default flag — look how it works. One account per category can be the
> default: when a cashier chooses Transfer, the default bank appears preselected —
> fewer clicks on a busy day. We already marked our CBE account and our Telebirr
> number as default. If you ever try to mark a second default in the same category,
> the system quietly moves the crown: the new one becomes default, the old one steps
> down. No drama, no double crowns.
>
> Golden habit for this tab: check an account number TWICE before saving — a wrong
> digit here means money that arrives somewhere you cannot see."

**OVERLAY** `Account numbers: copy, then check twice 🔍🔍`

---

### Scene 5 — Printer and Paper Size tabs · 7:40 – 9:20

**SCREEN** — Printer tab: **Printer Type** — Thermal (80mm) / Thermal (58mm) / Inkjet–Laser A4/A5 + **Save Printer Settings**. Paper Size tab: **Print Paper Preset** (80mm Receipt / 58mm / A5 / A4 / Custom), Size Label, Width (mm), Height (mm) + **Save Paper Size**.

**DO** — Point at the three printer options with the dropdown open. Switch to Paper Size: choose preset "80mm Receipt" → show Width 80 Height 297 → note that choosing "Custom…" unlocks manual typing. Save.

**SAY**
> "Tabs three and four — the two that decide how the customer's receipt looks.
> Printer: which machine sits at the till? Thermal 80mm — the classic receipt roll,
> tall and narrow. Thermal 58mm — the small cousin; some compact printers. Inkjet or
> laser on A4 or A5 — for shops printing clean invoices on full sheets. Choose, and
> click Save Printer Settings.
> Paper Size: the exact roll or sheet. Choose a preset once: 80-millimetre receipt —
> the most common in our shops. Look — Width eighty, Height two hundred ninety-seven,
> filled automatically. Or choose Custom and type your own measurements if your roll
> is unusual. Save Paper Size.
> Why do these two small tabs matter? Because a receipt that prints half-cut, or two
> centimetres too wide, turns every sale into a small argument with the paper. Set
> these two once, print one test receipt, and never think about them again. If the
> shop changes printers — come back to this page. The system, as always, keeps its
> promises."

**OVERLAY** `Wrong paper = ugly receipts. Choose, save, test once 🧾`

---

### Scene 6 — Settings manners (dos & don'ts) · 9:20 – 9:50

**SCREEN** — Editor card.

**SAY**
> "Before the door closes, three manners for the settings room.
> One: these four tabs affect every order and every receipt — the administrator
> handles them, nobody else.
> Two: change one thing at a time, save, and see its effect — especially the charge
> and VAT percentages.
> Three: write down what you changed and when — a small paper notebook in the drawer
> is a fine companion to a software settings room."

**OVERLAY** `One change → save → check → then the next`

---

### Scene 7 — Outro card · 9:50 – 10:10

**SAY**
> "You have explored the whole settings room: who we are, where money arrives, what
> prints and on what paper, plus the SMS test that reassures the whole shop.
> Practice: run the Send Test SMS to your own phone once — ask the owner's help if you
> are not the administrator.
> Next video is our graduation: one full day in the shop, all modules, one story —
> morning to evening. Bring everything you have learned."

**OVERLAY** `Practice: run Send Test SMS to your phone ▶`

---

## Production notes for the editor

- ⚠ ALWAYS blur the SMS API token box in post — treat it like a password on camera.
- Split the episode visually by tabs with a small tab-marker overlay top-left of the frame.
- Keep demo numbers (100013456789, 0900123456) — never real accounts; if using a real installation, blur all account numbers.
- The "Send Test SMS" scene benefits from a real cutaway of the phone buzzing.

## Common questions viewers will ask

1. **"I changed VAT — do old orders change?"** → No. Existing orders keep their numbers; new orders use the new percentage.
2. **"Two bank accounts, which to set Default?"** → The one used most often; the cashier can still choose the other on any specific payment.
3. **"Do I need a new token when SMS credit finishes?"** → Usually no — you top up credit with the provider; the token stays.
