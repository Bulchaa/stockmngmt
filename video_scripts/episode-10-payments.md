# 🎬 Episode 10 — Taking Payments: Cash, Bank Transfer & Telebirr

| | |
|---|---|
| **Series** | Yero Printing OMS — Video User Manual |
| **Runtime target** | 10 minutes |
| **Audience** | Counter staff, cashier, owner |
| **Prerequisite videos** | Episode 09 — Create Order |
| **Login used** | Admin (or Counter Sales) |
| **Demo data needed** | Order 0002 (Hana Tesfaye, Advance Payment, Banner) for the "pay later" demo; Order 0003 (Education Office, Loan, 9 000) for the big payment demo; Bank + Telebirr accounts from the master guide |

## What this lesson teaches

- The three ways money arrives: Cash, Bank Transfer, Telebirr
- Recording a payment while creating an order
- Recording a LATER payment through the "$" button on an existing order
- The Telebirr verification window, explained calmly
- Reading due amounts and paid status after each payment

> **BIG PICTURE:** every Birr that enters the shop passes through this screen once.
> If it is recorded here, the Reports count it. If it is not recorded here, the shop
> forgets it — and so should you imagine it never happened.

---

## SCRIPT

### Scene 0 — Intro card · 0:00 – 0:20

**SAY**
> "Printing is done on paper — but a shop runs on money. In this video you will learn
> to record every way a customer can pay, in the system: cash over the counter, a bank
> transfer, or Telebirr from a phone. Including the part that makes everyone nervous:
> the verification window. By the end, it will feel boring — which is exactly what
> money handling should feel like."

**OVERLAY** `10 · Payments — Cash · Transfer · Telebirr`

---

### Scene 1 — The three doors, and where they appear · 0:20 – 1:30

**SCREEN** — Editor diagram: An order → three payment icons: 💵 Cash / 🏦 Transfer / 📱 Telebirr. Then a screenshot of the "Paid in" dropdown on the order form.

**SAY**
> "There are three ways money enters this shop, and the system knows all three.
> Cash: the counter. Bank transfer: the customer's bank sends money to our account.
> Telebirr: mobile money, sent from the customer's phone.
>
> The system asks about the payment method in two situations.
> One: while creating the order, at the counter — which you saw in the last video.
> Two: later — when a customer comes back to settle a Loan or an Advance order.
> Different moments, same small section of the screen: the Paid In box, and the
> boxes that follow it. Let's meet them one by one."

**OVERLAY** `Same boxes — two moments: now, or later`

---

### Scene 2 — Cash (the quick one) · 1:30 – 2:30

**SCREEN** — Add Order form → payment block. Paid in = **Cash**.

**SAY**
> "Cash first, because it is the most common. On the order form, choose Paid in: Cash.
> Nothing else is needed — no numbers to copy. Type how much the customer handed
> over in Paid Amount, and the due amount does the rest of the thinking.
>
> One professional habit with cash: count it twice before you type the number, and
> say the amount aloud: 'You gave me eight hundred birr.' Then type. Both of you heard
> it, both of you remember it. Disagreements at the till almost always start from a
> number nobody said aloud."

**OVERLAY** `Count → say aloud → type 💵`

---

### Scene 3 — Bank transfer, the two extra boxes · 2:30 – 4:20

**SCREEN** — Order form, Paid in = **Transfer**. Show the two new boxes: **Select Bank Account** and **Transfer / Transaction Number**.

**DO** — Choose Paid in: **Transfer** (zoom). The two boxes appear. Open **Select Bank Account** → choose **Commercial Bank of Ethiopia**. Type a transaction number: `FT23098ABCD` (demo).

**SAY**
> "Now the bank transfer. Choose Paid in: Transfer… and look — the form grows.
> Two new boxes appear, because a bank transfer always has two witnesses.
>
> First witness: Select Bank Account. The small arrow lists the shop's own accounts —
> we set them up once in Settings; here they are: Commercial Bank of Ethiopia, and
> our Telebirr number. Choose the account that received the money. Choosing the right
> account is not paperwork — it is how the owner later knows which account to
> reconcile with the bank statement.
>
> Second witness: Transfer / Transaction Number. The bank gives the customer a long
> reference — letters and numbers — like FT, two three, zero nine, eight. Copy it here
> exactly. This string is what settles any dispute: 'I paid!' — 'Yes, FT23098ABCD,
> found it.' No string? Then politely ask the customer to show the transfer message
> on their phone — you cannot invent this number, and an order marked Transfer with
> an empty number is a hole in the accounts."

**OVERLAY** `Transfer = account + transaction number 🔎`

**TIP**
> "Type the transaction number from the customer's phone screen, not from memory —
> one wrong letter makes it unfindable."

---

### Scene 4 — Telebirr and the verification window · 4:20 – 6:40

**SCREEN** — Paid in = **Telebirr**. The Telebirr account box appears. Then the confirmation pop-up: "Telebirr Payment Confirmation / Do you want to continue and accept this transaction?" with Cancel / Continue.

**DO** — Choose **Telebirr**. Point at the Telebirr account shown. Type the transaction number from the demo SMS. When the pop-up appears, PAUSE on it — zoom — explain each button — click **Cancel** first to show nothing is lost; then repeat and click **Continue**. (If your setup cannot complete the demo verification, end the scene at the pop-up explanation and say "Continue when the transaction is real".)

**SAY**
> "And now the favourite one: Telebirr. Choose Paid in: Telebirr. The system shows
> our Telebirr account — the one that receives. The customer sends the money from
> their phone — or you send a payment request — and they get an SMS from Telebirr
> with a transaction number. Type that number here, exactly.
>
> Now the moment everyone asks about: when you save, a small window appears:
> 'Telebirr Payment Confirmation'. It asks: 'Do you want to continue and accept this
> transaction?' Read it carefully — this is the system's polite way of double-checking
> your facts. If the customer's phone has not yet shown 'success', or you mistyped
> a digit — click Cancel. Nothing is lost, nothing is saved; the money is not marked.
> Check the phone again, retype if needed.
> If the Telebirr message is real and the number matches — click Continue.
>
> Why all this ceremony for one number? Because mobile money is the easiest place to
> make a lazy mistake. The system would rather ask one extra question than let the
> shop's books show money that never arrived."

**OVERLAY** `Unsure? Cancel. Sure? Continue. ✅`

---

### Scene 5 — Money arriving LATER: the "$" button · 6:40 – 8:40

**SCREEN** — Manage Orders list → row of Order 0002 (Hana, Advance Payment, due 400) → click the **$** icon. Payment page: "Add Payments".

**DO** — Show the page top: customer details, bill number. Then the payment block: Advanced Paid 300 visible. In **Due Paid Amount in ETB** type `400`. Paid Status → **Full Payment**. Paid in → **Cash**. Show Due = 0. Click **Save Changes**.

**SAY**
> "Now the situation you will meet every single week: money arriving later.
> Hana took her banner with an advance payment — three hundred of seven hundred —
> and we saw a yellow 'Advance Payment' label in the orders list. Let's say she
> returns today with the remaining four hundred. Open Manage Orders, find her order,
> and click the dollar icon at the end of the line.
>
> This is the Add Payments page. Read the top: her name, her phone, her bill number —
> you are definitely in the right place. Look at the payment area: the three hundred
> she already paid is already here. The system remembers.
>
> Now: Due Paid Amount in ETB — the box for what she hands you now. She pays four
> hundred — I type 400. And watch the due amount: it goes to zero. The whole order
> is settled. I set Paid Status: Full Payment — the yellow label becomes green.
> Paid in: Cash — she paid at the counter.
> Click Save Changes.
>
> And the same automatic SMS may fly to Hana: 'Payment of 400 birr received.' She has
> the banner, you have the money, the system has the story — all three of you agree."

**OVERLAY** `$ button = record money that arrives later`

**DO (cont.)** — Show the updated order in the list: label now green **Paid**. Pause.

**TIP**
> "Partial money also works: if she brought only two hundred today, type 200, leave
> Advance Payment, save. The yellow label stays and the due shows 200 — the order
> quietly waits for the rest."

---

### Scene 6 — The big office payment · 8:40 – 9:40

**SCREEN** — Order 0003 (Education Office, Loan 9 000). Open **$**.

**SAY**
> "One more pattern — the big one. The Education Office has a red 'Loan' order:
> nine thousand birr, nothing paid yet, as offices do. The office now sends a bank
> transfer for five thousand.
> Dollar icon… Payment page. Due field: five thousand. Paid Status: Advance Payment —
> because four thousand still remains. Paid in: Transfer. Bank account: choose the
> one that received. And the transaction number from the office's transfer advice.
> Save Changes.
>
> The label turns yellow — Advance. In a few weeks they transfer the rest; you open
> this same page once more, and the order closes. Every step of this money journey
> is now visible to the owner — which is what keeps government deals calm and clean."

**OVERLAY** `Big orders: record each transfer as it lands`

**DO** — Complete the save (or stop at the pop-up if demo data must stay clean). Show final label.

---

### Scene 7 — Outro card · 9:40 – 10:00

**SAY**
> "You can now take money in all three ways, at the counter or weeks later, and make
> the system prove it with numbers the bank can match.
> Practice: on your own demo order, record a partial payment of 100 birr — watch the
> due amount change — then record the remainder and watch the red or yellow label
> turn green.
> Next video: orders for offices and organisations, where we reuse their saved
> customer details. Thank you for watching."

**OVERLAY** `Practice: partial payment → then finish it ▶`

---

## Production notes for the editor

- The Telebirr pop-up deserves a temporary spotlight (dim background) + 2 s hold before each button is discussed.
- For number moments (400 due, 800, 5 000), use an animated counter or a highlight flash on the changed cell.
- Keep a protective tone in this episode — no jokes about money; slow, confident speech builds viewer trust ("boring money is good money" money).
- If real bank names/numbers appear, replace with demo values in editing (blur or use overlay card).

## Common questions viewers will ask

1. **"The customer's Telebirr message shows a different number than they typed."** → Cancel, open the Telebirr message together with the customer, and re-enter carefully. Do not force it.
2. **"Can I change a payment after saving?"** → Corrections are possible by opening the order again; be accurate the first time to keep the audit story clean.
3. **"Which account should I pick?"** → The one where the money actually landed. Check the SMS/bank advice — never guess between accounts.
