# Knect 2.0 - Complete End-to-End Process (Lead to Close)

Updated: Friday, Dec 18, 2026  
Owner: Brian Faulk | Ops: Knect Biz Ops

## Goal
Orders first ($200K profit, then $1M). Knect Biz Ops runs outreach prep, monitoring, and website operations. Brian owns who gets contacted, pricing, contracts, and spending money. Nothing is sent to any prospect without Brian's approval.

---

## 1. Lead Sourcing & Selection
- **Niche priority order:**
  1. Outdoor product brands (lures, tackle, gear, e-commerce)
  2. Home services (roofing, HVAC, plumbing)
  3. Hunting outfitters and ranches
  - **Fishing charters are paused:** Both `Knect Charters` and `Knect Charters Challengers` were paused Dec 18, 2026 after 0 interested replies from 178 contacted.
  - **Excluded:** Upwork and Toptal.
- **List hygiene before loading:**
  - Verify email addresses and drop invalid or no-mail-server domains.
  - Check the global suppression/blocklist so no opt-out is ever emailed again.
- **Approval gate:**
  - Ops screens leads, writes each lead's custom opening observation, and loads a **Draft** campaign in Instantly.
  - Who gets contacted stays Brian's call. No campaign launches until Brian reviews and activates it.

## 2. Site Check (Before Email 1)
- Inspect each prospect's live website on mobile and desktop for one specific, checkable issue (mismatched call button, outdated dates, unclear product availability, missing estimate path).
- **Niche rule:** Only point out missing prices if that business wants prices public. Never push "your prices say call" at owners who intentionally want phone calls.

## 3. Email 1 Standard (Day 0 - Cold Opener)
- **Sending setup:** Instantly, 5 warmed `crestadvance.com` accounts, Mon-Fri 8:00 AM-12:00 PM CT, plain text, tracking off, stop on reply.
- **Daily volume ramp:** 50/day Week 1 -> 75/day Week 2 -> 100/day Week 3 -> 125/day Week 4 (hold or step back if bounce > 2% or any inbox warmup score < 95).
- **Copy rules:**
  - Under 100 words total (target 65-75 words)
  - Lowercase, specific subject line about their site (`{{localSubject}}`)
  - One specific opening observation about their site (`{{openingLine}}`)
  - One checkable problem question (`{{localCheck}}`)
  - One low-friction line: `If it's worth a look, reply "send it" and I'll show you what I'd change.`
  - **No Wave Dancer name-drop in Email 1**
  - **No mockup offers in Email 1**
  - **No pricing in Email 1**
  - **No exclamation marks**
  - Signed `Brian / Knect / (832) 665-9284` with plain Unsubscribe link (`https://knectbiz.com/unsubscribe/`)

## 4. Follow-Up Sequence (Same Thread, Stops Immediately on Reply)
- **Email 2 (Day 3-4, under 60 words):** Wave Dancer proof is saved for Email 2 (`https://wavedancercharters.com`, trips and prices up front, mobile booking) plus a one-line check-in ("Want me to send what I'd change on yours?").
- **Email 3 (Day 10, under 40 words):** Polite close-out ("Last note from me... If not, no problem at all.").
- *Current state:* `Knect 2.0 - Wave 1 (Ready to Launch)` sits in Draft with 13 clean non-charter leads waiting on Brian's review.

## 5. Reply Monitoring (Automated, Weekdays)
- Automated 30-minute monitor runs **Mon-Fri, 8:00 AM-7:30 PM CT**, checking both Instantly Unibox and Gmail (`brian@knectbiz.com`).
- **Auto-replies:** Ignored, return date logged.
- **Opt-outs / "stop" / "unsubscribe":** Stopped immediately across all campaigns and added to Instantly's global blocklist.

## 6. Warm Replies vs. Hot Leads
- **Warm reply ("yes, show me", general question, no price/buying signal yet):**
  - Instantly stops automatically.
  - Ops drafts a short personal reply in Gmail (`brian@knectbiz.com`) for Brian's review (one thread, no pricing, no pushy follow-ups).
  - Preview pages (with the look counter) are only built after a prospect says yes to seeing something, and never carry pricing.
- **Hot lead (asks about price, says yes to a quote, pushes back on price, or shows clear buying intent):**
  - Immediate alert to Brian via text and email:
    `Knect HOT LEAD - [Name], [Business]`
    Includes their exact words and what they want.
  - **Zero pricing is ever sent without Brian's explicit yes.**
- **Price Ask (after Brian has engaged a hot lead):**
  - Alert format: `Knect PRICE ASK - [Name], [Business]`
- **Ready to Sign:**
  - Alert format: `Knect READY TO SIGN - [Name], [Business]`

## 7. Pricing, Contract & Close Handoff
- Brian handles all pricing, quotes, negotiations, and contracts.
- Once the customer signs and Brian hands off the project, Ops handles website build files, preview/staging, GitHub (`brianknec/knectbiz`), and Hostinger deployment packages.

## 8. Website & Niche Silo Pages Role in the Funnel
- Prospects Google Knect before replying to a cold email.
- **Homepage + Our Work:** Redesigned black-and-blue, under 400 words, mobile-first, CTA to `knectbiz.com/checkup` for instant credibility.
- **Niche silo pages:** `/fishing/`, `/hunting/`, and `/websites-for-roofers-and-contractors/` back up niche authority and are linked only in one-to-one replies (never in Email 1).
- **Supporting inbound layer:** Google Business Profile (Hitchcock/Galveston County), free directories, and aligned Facebook, YouTube, and X profiles pointing to `/checkup`.

## 9. Evening Scoreboard (Automated, Weekdays)
- Runs **Mon-Fri at 6:00 PM CT**.
- Max 5 lines, phone-readable: sent today and all-time, bounce rate, replies, interested/hot leads, orders, and any watch item or decision needed from Brian.
