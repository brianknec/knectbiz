# Knect 2.0 — The Rebuild
Built from live Instantly + Gmail data pulled Dec 18, 2026 (read-only).
One operator. One goal: orders. First $200K profit.

## WHAT THE LIVE DATA ACTUALLY SAYS (read this first)

1. Outdoor Batch 1 and Knect Charters ran the SAME 3-step sequence, word for word. So the template alone doesn't explain 6 interested vs 0.
2. The Email 1 that actually went out in Outdoor Batch 1 (quoted inside the prospects' replies) ended with:
   "Want me to send a quick mockup of what your homepage could look like? No charge."
   Every one of the 6 interested leads replied to THAT version. The saved template today asks for a quote instead, and the later Challenger Email 1s run 121-185 words. The Dec 17 launch (60 contacted, 0 replies) used the long versions.
3. Outdoor's opener was one specific, checkable thing on THEIR site ("Your Stuttgart homepage still says you are booking duck hunts for the 2024-2025 season"). Subject lines were lowercase and specific ("your offshore rates page").
4. Outdoor was a mixed outdoor list: guides, charters, hunting, tackle/lure makers, plus some unrelated businesses. Charters was also mixed (about 63 fishing, 61 hunting, 25 other), so "charters vs outdoor" is not a clean niche split.
5. Why Charters died: 0 interested from 149 contacted. Its 2 human replies were both negative ("I've asked twice to unsubscribe me" and "we already have a web guy... we intentionally do not have pricing on the pages"). Its Email 1 pushed "your prices say call" at captains who WANT the phone call, and some hide prices on purpose. 5 bounces on 149 contacted (3.4%), and it went out Dec 14-18, in the off-season and holiday stretch when captains are least in their inbox.
6. Deliverability warning: Salt Fork Ranch wrote "I've asked twice to unsubscribe me." Opt-outs must be honored on the first request, across every campaign.

WHY THE 6 INTERESTED LEADS DIDN'T CLOSE
- Eric, Liquid Lifestyle Charters: "Sure that would be great." Mockup sent, then a priced proposal (Dec 6), "did my mockup hide in spam?" (Dec 10), 20% off sale (Dec 16). No reply after the mockup.
- Carey, Clear Lake Texas Fishing Trips: wanted off FareHarbor and to "talk next week about cost." Got 2 replies the same day, then a proposal. On Dec 9 he pushed back on budget ("can't do Option 3 at the Option 1 price"). No close.
- John Hughes, CAT Sport Fishing: mockup, proposal with pricing (Dec 6), more preview emails, asked "How do you charge?" (Dec 11), got options + agreement + pricing page + 2 chasers. Dec 14: "Relax. I'll get to it. I have 7 companies... after Christmas." Still warm, parked.
- Chad, Arkansas County Guide Service: "Yes sir would love to see." Mockup AND priced proposal the same day (Dec 7). Preview page had 0 looks and was taken down Dec 11. Sale email Dec 16. No reply.
- Michael Bosse, Down South Lures: "I'll holler at you this week." One follow-up Dec 8. Went quiet.
- Captain Donnie, Galveston Saltwater Charters: "Yes, please!" Mockup sent Dec 9. Went quiet.
- (Duck Droppers asked about fees, got prices, and passed: "way too expensive and plus I'm only active 3 months.")

The pattern: the cold email worked. The leak is AFTER the yes. A "yes, show me" got turned into a mockup plus pricing within days, then repeated nudges, from a second mailbox. Fix the follow-through before scaling volume.

## 1. THE DAILY MACHINE

Moving parts (4):
- Instantly: sends the cold sequence and catches replies (Unibox).
- Gmail (brian@knectbiz.com): all one-to-one replies after a prospect answers, plus drafts and alerts to Brian.
- GitHub (brianknec/knectbiz) + Hostinger File Manager: the website and any preview page.
- One Ops Agent (me): runs all of it, 24/7.

What talks to what:
Instantly reply -> I read it within 60 min -> sort it ->
  HOT: alert Brian right away, draft nothing priced.
  Warm ("yes, show me" / question): draft a short personal reply in Gmail for sending, no price.
  No / stop / unsubscribe: stop them everywhere, suppress, never email again.
  Auto-reply: ignore, note the return date.

Daily schedule (Central):
- 6:30 AM: list prep. Verify new leads, drop risky/unverified, write the specific opening line for each, check word count and rules.
- 8:00 AM-12:00 PM: Instantly send window (weekdays). Morning only; owners read early.
- Every 30-60 min, 7 AM-9 PM: reply sweep of Instantly Unibox + Gmail. Hot leads alerted immediately.
- Same business day: every human reply gets a response drafted within 2 hours.
- 6:00 PM: hygiene. Bounces, opt-outs, suppression list, per-inbox health, tomorrow's queue.
- 7:00 PM: one 5-line pulse to Brian (only if something happened; otherwise skip).
- Friday: weekly scoreboard vs the gates in section 6.

Ramp to 125/day (keep each inbox healthy):
- Week 1: 10/day per inbox = 50/day
- Week 2: 15/day per inbox = 75/day
- Week 3: 20/day per inbox = 100/day
- Week 4: 25/day per inbox = 125/day (about 2,500-2,750/month)
- Hold or step back one level if bounce rate goes over 2% or any inbox health score drops under 95.
- Only verified emails get loaded. Skip catch-all/unknown unless verified. Plain text, no tracking pixels, no links in Email 1 except the unsubscribe link.
- Stop a campaign for that lead the moment they reply. One person, one thread.

Standing rules inside the machine:
- No price, quote, proposal, or discount to any prospect without Brian's yes.
- Hot lead = asked about price, said yes to a quote, pushed back on price, or clear buying intent -> Knect HOT LEAD alert.
- Who gets contacted stays Brian's call: I prepare lists and copy, and flag any new niche before first send.

## 2. THE EMAIL SEQUENCE

3 emails over 10 days. Plain text. Signed Brian.

EMAIL 1 (Day 0) - 60-80 words. One specific observation about their site + one question they can check on their phone + one low-friction ask.
- The ask goes back to what earned the yes replies: offer to SHOW what I'd change. It is not a mockup promise and not a price ask.
- No Wave Dancer. No mockup offer. No price talk. No exclamation marks. Plain unsubscribe link.

EMAIL 2 (Day 3, same thread) - under 60 words. Wave Dancer proof goes here, never in Email 1: "Following up on my note about {{localSubject}}.
We built the new site for Wave Dancer Charters in Galveston: https://wavedancercharters.com Every trip and price is up front, and booking works from a phone.
Want me to send what I'd change on yours?
Brian
Knect
Unsubscribe: https://knectbiz.com/unsubscribe/"

EMAIL 3 (Day 10, same thread) - under 40 words. Easy out:
"Last note from me. If your site is ever something you want a second set of eyes on, just reply and I'll send what I found. If not, no problem at all.
Brian
Knect
Unsubscribe: https://knectbiz.com/unsubscribe/"

EMAIL 1 TEMPLATE
Subject: {{localSubject}}

{{openingLine}}

{{localCheck}}

If it's worth a look, reply "send it" and I'll show you what I'd change.

Brian
Knect
(832) 665-9284

Unsubscribe: https://knectbiz.com/unsubscribe/

EXAMPLE A - OUTDOOR / TACKLE BRAND
Subject: Finding the Super Model colors on your shop

Your Super Model 5" page opens by saying you don't keep every color in stock, but a buyer can't tell which colors are actually available.

Open that page on your phone. Can you tell which colors you can order today?

If it's worth a look, reply "send it" and I'll show you what I'd change.

Brian
Knect
(832) 665-9284

Unsubscribe: https://knectbiz.com/unsubscribe/

EXAMPLE B - HOME SERVICES (ROOFING / HVAC / PLUMBING)
Subject: your roof replacement page

Your roof replacement page lists the shingle brands you install, but a homeowner who wants a ballpark has to call or fill out a form to get one.

Open that page on your phone. Can you find a starting price or a one-tap way to ask for an estimate?

If it's worth a look, reply "send it" and I'll show you what I'd change.

Brian
Knect
(832) 665-9284

Unsubscribe: https://knectbiz.com/unsubscribe/

EXAMPLE C - HUNTING OUTFITTERS / RANCHES
Subject: your whitetail hunts page

Your whitetail hunts page lists the season dates and the lodge, but the price for a three-day hunt says to call.

Open that page on your phone. Can a hunter see what a three-day hunt starts at without calling?

If it's worth a look, reply "send it" and I'll show you what I'd change.

Brian
Knect
(832) 665-9284

Unsubscribe: https://knectbiz.com/unsubscribe/

Checked with Python (whole email incl. subject, signature, unsubscribe):
- A Outdoor/tackle: 70 words
- B Home services: 75 words
- C Hunting: 65 words
- Exclamation marks: 0 in all three. Wave Dancer in Email 1: none. Mockup offers: none. Unsubscribe link present: yes (page returns 200).

Niche rule for the opener: only point at a missing price if that business wants prices public. Captains who say "I want people to have to call" get an opener about booking, photos, or mobile layout instead.

## 3. NICHES: NEXT, IN ORDER

Why Outdoor worked: short, specific, personal opener + a free, easy "show me" ask, sent to outdoor owners who read Gmail on their phones and whose sites had obvious, checkable problems.
Why Charters died: same template, but the angle (hidden prices) fought how many captains sell, 3.4% bounce, off-season/holiday timing, and mixed list quality.

Order:
1. OUTDOOR PRODUCT BRANDS (tackle, lures, rods, outdoor gear, online stores). Year-round revenue, sell online, a bad shop costs sales daily. Down South Lures (owner/CEO replied) came from this group. Proof point: Myrl's Country store on knectbiz.com.
2. HOME SERVICES (roofing, HVAC, plumbing). Highest ticket jobs, owners lose real money when the site or Google listing fails, they read email. Verified lists already exist: Fort Worth roofing (65 verified), OKC HVAC (48), Austin (63), San Antonio (76), Dallas (63), Houston (65) home services. About 380 verified contacts ready to screen.
3. HUNTING OUTFITTERS / RANCHES, in season now (deer and duck season). Higher ticket hunts. Use the hunting opener, not the charter angle. Watch for owners out in the field (one auto-reply said replies take 4-5 days).
4. FISHING GUIDES / CHARTERS: paused as a cold niche. Only warm threads continue (John Hughes said after Christmas). If retried, new angle, verified list, in season.

Not next: Houston law firms and Dallas insurance agencies. Slower buyers, and their lists have more unverified emails (24 and 43).

Existing drafts, my recommendation (Brian decides who gets contacted):
- "Knect HOLD - do not launch" (51, mostly fishing charters) and "Knect Challengers Dec 18" (7 charters): don't launch as-is. Wrong niche right now, and the copy isn't the new Email 1.
- 16 uncontacted in Local Business Challengers (roofers + tackle): best fit for the new Email 1 once Brian okays the niche.

## 4. WHAT BRIAN SEES ON HIS PHONE

Only three kinds of messages. Nothing else.

A) INSTANT, when a lead is hot:
Knect HOT LEAD - Carey, Clear Lake Texas Fishing Trips
They said: "maybe we can talk next week about cost to do that"
Want: off FareHarbor, better site
Next: waiting on your call. No price sent.

B) When a lead is ready to sign:
Knect READY TO SIGN - John Hughes, CAT Sport Fishing
They said: "..."
Wants: ...
Next: agreement/pricing is yours.

(PRICE ASK only after Brian has already engaged with that hot lead.)

C) ONE pulse, 7 PM, max 5 lines (skip if nothing happened):
Knect pulse - Fri Dec 18
Sent today: 50 | Bounce: 1.2%
Replies: 3 (1 hot, 1 warm, 1 no)
Hot leads sent to you: 1
Orders: 0 | Pipeline: $0
Needs you: nothing

Friday adds one line: week vs gates (on track / behind).
No launch links. No process chatter. No reports to read.

## 5. WHAT GETS BUILT ON KNECTBIZ.COM FIRST

What's live today: WordPress site, about 1,376 words on the homepage. Headline "Need help with your website?" Pages: Home, Services, Free Checkup (14-point inspection), Our Work (Wave Dancer, Myrl's Country, a lure maker), About, Contact. Niche pages already exist: /fishing/, /hunting/, /websites-for-roofers-and-contractors/. City pages: Galveston, League City, Texas City, Houston. The checkup funnel is already built. /unsubscribe/ works.

The call: REDESIGN THE HOMEPAGE + OUR WORK FIRST. Prospects who reply look us up before they answer. A prospect checking out Knect is the only traffic that matters right now. The checkup funnel already exists, so it doesn't need building. Silo pages exist too; they get tightened, not built from scratch.

Week 1: Homepage redesign in GitHub (brianknec/knectbiz). Black and blue Knect identity. Video checklist: consistent colors, generous padding, real photos (Wave Dancer, Myrl's), one obvious CTA (call or reply), cut the homepage to the essentials, phone-first. Deploy by Hostinger File Manager upload (Git deploy is off). Back up public_html first.
Week 1 (same pass): Our Work page cleaned up with the 2-3 real projects and results.
Week 2: Tighten the existing silo pages (/fishing/, /hunting/, roofers/contractors) to match the new look. Add one for outdoor/tackle brands if that niche is approved. Link each cold email niche to its matching page only in replies, not Email 1.
Week 3: Google Business Profile for Knect in Hitchcock/Galveston County + free directory listings (Clutch, Yelp, Yellowpages, Whitepages, Foursquare, MerchantCircle). Facebook, YouTube, X audit and cleanup to match the new look.
Later: Chamber of Commerce, Folio RFPs, helpful Reddit answers.
Never: Upwork, Toptal.

Preview pages: only built after a prospect says yes to seeing something. Keep the look counter already on the preview pages. Keep preview work small: one page, sent fast, no pricing attached.

Inbound never takes time from outbound during the send window. Outbound gets orders sooner.

## 6. THE 30-DAY SCOREBOARD

Benchmarks: Outdoor Batch 1 real reply rate about 2% (about 21 real replies / 520 contacted); 6 interested. Beat 2%.

Week 1
- Site: homepage redesign live.
- Sent: about 250 (50/day). Bounce under 2%.
- Positive replies: at least 2.
- Every human reply answered same day. 0 opt-out misses.

Week 2
- Sent: about 375 (75/day). Bounce under 2%.
- Positive reply rate at or above 2% per niche.
- Hot leads to Brian: at least 2 cumulative.
- Silo pages tightened.

Week 3
- Sent: about 500 (100/day). Bounce under 2%.
- Hot leads: at least 4 cumulative. Quotes sent by Brian: at least 2.
- Google Business Profile + directories done.

Week 4
- Sent: about 625 (125/day). Bounce under 2%.
- Positive reply rate above 2%.
- Hot leads: 6+. Quotes: 3+. Orders closed: 1 or more.
- Revenue and profit logged toward $200K. Monthly run-rate shown on the Friday scoreboard.

Kill / pivot triggers:
- A niche under 1% positive replies after 150 contacted: stop it, switch angle or niche.
- Bounce over 2% on any day: pause that list, re-verify before sending more.
- Any opt-out emailed again: stop, fix suppression before next send.
- Positive replies but no hot leads after 2 weeks: the follow-through is the problem, not the email. Fix the reply handling (fast, short, no early pricing, one thread).
- Hot leads but no quotes: Brian review of what the hot leads wanted.
- Quotes but no orders after 30 days: pricing/offer conversation with Brian.

## FIRST MOVES (no sends, no campaign changes made)

1. Brian: OK the niche order (outdoor brands, then home services, then hunting).
2. Me: homepage redesign in GitHub, ready for File Manager upload.
3. Me: screen the verified home services lists and write specific openers for the new Email 1.
4. Me: reply-sweep routine every 30-60 min with hot-lead alerts.
5. Re-engage warm threads only with Brian's OK: John Hughes (after Christmas), Carey, Eric, Chad, Michael, Captain Donnie. Short, no price.
