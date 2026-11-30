# 🎬 Episode 14 — SMS Log: Every Automatic Customer Text in One Place

| | |
|---|---|
| **Series** | Yero Printing OMS — Video User Manual |
| **Runtime target** | 5 minutes |
| **Audience** | Counter staff, manager, owner |
| **Prerequisite videos** | 09 (Create Order), 13 (Order Process) |
| **Login used** | Admin (needs Orders → View permission) |
| **Demo data needed** | SMS enabled with a demo token, and 3–4 sent messages logged (order created, status change, payment) |

## What this lesson teaches

- What triggers an automatic SMS (order created / status change / payment received)
- Reading the SMS Log table: bill, phone, type, message, Sent/Failed, date-time
- What "Failed" means and what to do
- How to switch SMS on/off and test it (preview of Episode 16)

> **WHY THIS MATTERS:** each automatic message replaces a phone call — and a written
> message never says "I'm sorry, I forgot to call you."

---

## SCRIPT

### Scene 0 — Intro card · 0:00 – 0:15

**SAY**
> "Every order in this system can text the customer automatically: order received,
> work started, work finished, money received. This video shows where those messages
> live — the SMS Log — and what to do when one fails."

**OVERLAY** `14 · SMS Log — the shop's automatic voice 📱`

---

### Scene 1 — Where the messages come from · 0:15 – 1:20

**SCREEN** — Editor card: three trigger arrows → Create Order ✉️ · Status Change ✉️ · Payment ✉️.

**SAY**
> "Three moments trigger an automatic message to the customer, if their phone number
> is saved and SMS is switched on.
> First: when you create an order — 'Order received, thank you.'
> Second: when the workshop changes the status — 'Your job is now under process' or
> 'Your order is ready.'
> Third: when money is recorded — 'Payment received, thank you.'
> You never type these texts. The system writes them, signs them with the shop's name,
> and — most importantly — keeps the whole story in one list. Open the left menu:
> SMS Log."

**OVERLAY** `3 triggers: order · status · payment`

---

### Scene 2 — Reading the SMS Log · 1:20 – 2:50

**SCREEN** — Left menu → **SMS Log**. Table: ID · Bill No · Phone · SMS Type · Message · Status · Date Time.

**DO** — Pan across columns. Zoom a **Sent** status and a **Failed** status if present. Read one full message aloud slowly.

**SAY**
> "This is the log — every message, exactly as the customer received it.
> Columns: ID and Bill No — which order it belongs to; click nothing, just read the
> number. Phone — where it went. SMS Type — which of the three moments triggered it:
> order created, status change, or payment. Message — the full text; let me read one:
> 'Yeroo: Order number zero zero zero four received. Total: eight hundred fifty birr.
> Thank you!' — short, polite, and always the same shape, so customers trust it.
> Status — the heart of this page: SENT, if the message left the system successfully;
> FAILED, if it did not. And Date Time — the exact minute, for peace of mind.
> When a customer says 'I didn't get a message', this is the first place to look —
> and the answer is usually already written here."

**OVERLAY** `Sent = delivered to the network · Failed = we must retry`

---

### Scene 3 — When a message fails · 2:50 – 3:50

**SCREEN** — Zoom on a **Failed** row (create one in demo by using a wrong phone number, or use existing).

**SAY**
> "Let's talk honestly about Failed. A message fails when the number is wrong, the
> phone is off for a long time, or the SMS credit with the provider has run out.
> The system never hides this — the word Failed sits right here in red.
> What do you do? Step one: check the phone number on the order — a single missing
> digit fails forever; edit the customer or the order and fix it. Step two: check with
> the owner whether the SMS account still has credit — there is a test button in
> Settings we will show in the settings video. Step three: call the customer the old
> way and tell them yourself. Technology serves people — never the other way around."

**OVERLAY** `Failed → fix number → check credit → or just call ☎️`

---

### Scene 4 — On, off, and the test message · 3:50 – 4:40

**SCREEN** — System Configuration → Company tab → "SMS Settings (GeeSMS)" section (preview only).

**SAY**
> "One last thing to know — where the switch lives. Open System Configuration, then
> the Company tab, and scroll to SMS Settings. Three things live here: Enable SMS —
> Disabled or Enabled, the master switch; the API token — the shop's digital stamp
> with the SMS provider, filled once by whoever set up the system; and a Send Test SMS
> button that proves everything works — you type a phone number, send, and wait for
> the phone in your hand to buzz.
> If the owner ever says 'stop the messages' — this is the switch. And the full
> story of this screen is exactly our next episode, after the reports."

**OVERLAY** `The switch lives in Settings → Company → SMS 💡`

**DO** — Show the Configuration → Company tab briefly, pointing at Enable SMS, the token box and Send Test SMS. Do not save anything.

---

### Scene 5 — Outro card · 4:40 – 5:00

**SAY**
> "You now know what sends messages, how to read every one in the log, what Failed
> means and the three calm steps after it.
> Practice: open the log and find the message sent for the last order you created —
> if there is none, check whether that customer's phone number is saved.
> Next video: Reports — where all this recorded truth turns into the owner's
> favourite picture. Thank you for watching."

**OVERLAY** `Practice: find your last order's SMS ▶`

---

## Production notes for the editor

- Zoom on the word "Sent" and "Failed" — colour matters (green/red).
- Read the sample message aloud exactly — viewers remember the tone the customer receives.
- Show one real phone receiving the test SMS if possible (cutaway shot) — powerful B-roll.
- Keep customer phone numbers masked in post if they are real (demo numbers only per this pack).

## Common questions viewers will ask

1. **"A customer got two messages for one order."** → If a payment was also recorded that moment, two different triggers fired — each with its own honest reason.
2. **"Can I resend a failed message?"** → There is no resend button; fix the number (and credit) and the next trigger will send — or call the customer.
3. **"Can customers reply?"** → No — these are one-way notifications from the shop.
