# Moneo UI/UX Design System

## Purpose

This skill defines the visual language, interaction design, and UI implementation rules for Moneo.

Moneo is a personal finance application, but it must **not look like a conventional banking application, corporate fintech dashboard, or generic AI-generated SaaS product**.

The intended feeling is:

> **A playful personal money journal that happens to be an app.**

Moneo should feel human, tactile, slightly imperfect, warm, and lively while remaining highly usable and financially trustworthy.

---

# 1. Core Design Philosophy

## 1.1 Human, not sterile

Moneo should feel like something a person intentionally designed and cared about.

Avoid visual patterns that make the application feel automatically generated:

- excessive rounded rectangles
- excessive cards
- perfectly uniform iconography everywhere
- generic blue/green fintech palettes
- glassmorphism
- excessive gradients
- giant dashboard statistics
- unnecessary shadows
- excessive whitespace with no personality
- generic SaaS illustrations
- decorative elements that have no relationship to the content

Moneo should have visual character.

---

## 1.2 Imperfect visuals, precise UX

This is a fundamental Moneo principle:

> **The visual layer can be imperfect. The interaction layer must not be.**

Visual elements may intentionally contain:

- hand-drawn lines
- slightly irregular icons
- doodles
- handwritten annotations
- organic shapes
- subtle texture
- imperfect illustrations
- pixel-art details

However:

- spacing must remain intentional
- touch targets must remain accessible
- controls must be predictable
- alignment must remain readable
- information hierarchy must remain clear
- navigation must remain consistent
- forms must remain easy to use

Do not make the interface randomly crooked or difficult to use simply to appear handmade.

---

# 2. Visual References

The following references establish the intended visual direction.

### Reference A — Organic containers

Use the first provided reference as inspiration for:

- organic card silhouettes
- soft irregular edges
- layered surfaces
- tactile depth
- rounded-but-not-perfect containers
- visual hierarchy
- lively composition

Do NOT copy the reference literally.

Moneo should derive its own visual identity from the principles.

### Reference B — Pixelated atmosphere

Use the second provided reference as inspiration for:

- pixel-art texture
- visible but restrained pixel structure
- nostalgic digital character
- subtle background patterns
- occasional pixel-art illustrations

Pixel treatment should support the UI rather than compete with financial information.

### Reference C — Muted palette

Use the third provided reference as the foundation for Moneo's core palette.

---

# 3. Color System

Moneo uses a muted, earthy palette.

## Core palette

```text
Deep Teal       #2A4343
Muted Teal      #416B66
Olive Gray      #646756
Warm Cream      #F1D49A
Terracotta      #D35E36
Muted Sage      #C0C29D
```

These colors should remain relatively muted.

Do not introduce highly saturated neon versions of these colors unless explicitly requested.

---

## 3.1 Semantic usage

### Deep Teal — Primary Dark

Use for:

- primary text where appropriate
- strong headings
- navigation emphasis
- important controls
- dark surfaces
- major visual anchors

### Muted Teal — Primary Accent

Use for:

- primary actions
- selected navigation
- interactive states
- positive emphasis where appropriate
- buttons

### Olive Gray — Secondary

Use for:

- secondary text
- muted controls
- supporting UI
- subtle visual elements

### Warm Cream — Warm Highlight

Use for:

- backgrounds
- highlighted surfaces
- goals
- positive warmth
- decorative elements

### Terracotta — Strong Accent

Use sparingly for:

- expenses
- warnings
- important negative financial states
- expressive illustrations
- visual emphasis

Do not automatically equate every red/terracotta element with an error.

### Muted Sage — Soft Accent

Use for:

- secondary surfaces
- savings-related visual treatment
- calm highlights
- backgrounds
- supporting illustrations

---

# 4. Financial Color Semantics

Financial meaning must remain consistent.

Recommended semantic mapping:

```text
Income / Gain       Muted Teal
Savings             Muted Sage
Goals               Warm Cream / Sage
Expense             Terracotta
Debt                Olive Gray / Terracotta when negative
Neutral             Deep Teal / Olive Gray
```

Color must never be the only indicator of financial meaning.

Always support color with:

- labels
- icons
- signs
- typography
- context

For example:

```text
+ ₱ 8,500.00
```

should not rely solely on green/teal to communicate income.

---

# 5. Background

Moneo should avoid a completely sterile white application background.

The default environment should feel closer to:

> **paper + muted digital texture**

Use a warm neutral base with subtle pixelated texture.

The texture should be:

- low contrast
- restrained
- atmospheric
- consistent
- non-distracting
- responsive

The background should never reduce readability.

---

## 5.1 Pixel texture rules

Pixel texture may be implemented using:

- CSS patterns
- carefully designed raster assets
- SVG patterns
- pixel-art illustrations

Avoid large photographic backgrounds.

Avoid noisy full-screen textures.

The texture should generally remain behind the content rather than becoming content itself.

---

# 6. Organic Containers

Moneo containers should not default to ordinary rectangles.

Preferred shape:

> **Soft organic blob + rounded card**

The silhouette should feel subtly irregular.

Avoid:

```text
Perfect rectangle
Perfect circle
Excessive pill
```

Prefer:

```text
Rounded organic shape
     ↓
slightly uneven curvature
     ↓
subtle asymmetry
```

The irregularity should remain controlled.

---

## 6.1 Card depth

Cards may have subtle tactile depth.

Preferred techniques:

- soft low-opacity shadow
- subtle offset shadow
- layered background shape
- thin border
- slightly contrasting surface

Avoid:

- giant shadows
- floating glass cards
- strong glow
- excessive blur
- dramatic 3D effects

The goal is:

> **paper sitting slightly above a surface**

not:

> **floating futuristic glassmorphism**

---

# 7. Card Density

Do not put every piece of information into a card.

Cards should communicate meaningful grouping.

Good:

```text
┌ Organic balance card ┐
│ Available            │
│ ₱ 24,580.00          │
└──────────────────────┘
```

Bad:

```text
┌ Card ┐
┌ Card ┐
┌ Card ┐
┌ Card ┐
┌ Card ┐
┌ Card ┐
```

Moneo should retain breathing room and hierarchy.

---

# 8. Typography

Moneo has three typography personalities.

## 8.1 Personality Typeface — Schoolbell

Use **Schoolbell** for:

- major friendly headings
- selected section titles
- annotations
- empty-state messages
- playful labels
- occasional emphasis
- celebratory moments
- handwritten visual details

Schoolbell should create personality.

It should NOT be used for:

- long paragraphs
- dense transaction lists
- form fields
- tiny labels
- every piece of UI

Do not overuse it.

---

# 9. Financial Typeface — Courier Prime

**Courier Prime is the preferred typeface for financial values.**

It is one of Moneo's visual signatures.

Use Courier Prime for:

- account balances
- transaction amounts
- totals
- goal amounts
- savings amounts
- debt amounts
- financial summaries
- monetary values
- important numeric statistics
- selected percentages where appropriate

Example:

```text
AVAILABLE

₱ 24,580.00
```

The number should visually resemble something printed into a financial record, passbook, receipt, or ledger.

---

## 9.1 Financial numbers

Financial values should have strong hierarchy.

Example:

```text
Available

₱ 24,580.00

+ ₱ 8,500.00 this month
```

The largest value should use Courier Prime.

Do not use decorative typography that reduces numeric readability.

---

# 10. General UI Typeface

Use a clean, highly readable sans-serif for:

- navigation
- body text
- descriptions
- buttons
- forms
- secondary information
- transaction descriptions
- settings

The sans-serif should contrast with Schoolbell and Courier Prime.

The typography system should therefore feel like:

```text
Schoolbell
    ↓
Human / personality

Sans-serif
    ↓
Digital / usability

Courier Prime
    ↓
Financial / ledger
```

This three-part typographic system is a defining Moneo characteristic.

---

# 11. Typography Hierarchy

Use a restrained hierarchy.

Suggested starting scale:

```text
Display       32–40px
Heading       24–30px
Section       18–22px
Body          15–17px
Secondary     13–14px
Caption       11–12px
Money         context-dependent
```

Do not make every heading huge.

Typography hierarchy should be driven by information importance.

---

# 12. Icons

Moneo should avoid a completely uniform, perfectly geometric icon set.

Preferred visual language:

> **hand-drawn / sketch-like / slightly imperfect**

Icons may contain:

- uneven strokes
- subtle asymmetry
- hand-drawn curves
- doodle-like details
- organic shapes

The goal is to make the interface feel human.

---

## 12.1 Icon consistency

"Imperfect" does NOT mean random.

Icons should still share:

- approximate visual weight
- stroke character
- scale
- placement rules
- semantic clarity

Do not mix unrelated icon styles.

---

# 13. Illustrations

Illustrations should feel:

- handmade
- editorial
- slightly nostalgic
- playful
- restrained
- related to personal finance

Possible visual languages:

- doodles
- pixel art
- hand-drawn objects
- small illustrated objects
- notebook-style annotations

Avoid:

- generic AI-looking 3D characters
- corporate stock illustrations
- excessive gradients
- generic abstract blobs
- overly polished vector characters

---

# 14. Navigation

Primary navigation:

```text
Reports     Today     +     Goals     Settings
```

The `+` action is the primary financial action.

The `+` action should have stronger visual emphasis than ordinary navigation.

The `+` should feel like:

> **"Do something with my money."**

rather than simply another navigation tab.

---

# 15. Default Screen

The **`+` action screen is the default landing screen**.

This is intentional.

Moneo is action-oriented.

When the user opens Moneo, the primary question should be:

> **What do you want to record?**

rather than:

> **Here is your dashboard.**

The default experience should make these actions immediately understandable:

```text
Expense
Gain / Income
Savings
Debt Payment
```

The exact flow and financial rules are defined by the PRD.

---

# 16. Primary Action

The primary action should have a distinctive visual treatment.

It may use:

- organic shape
- stronger accent
- hand-drawn icon
- subtle depth
- playful micro-animation

Avoid making it look like a generic circular floating action button.

The shape may be circular-ish or organic, but should belong to the Moneo visual language.

---

# 17. Bottom Sheets

Bottom sheets are appropriate for quick financial entry.

They should feel like a piece of paper being pulled upward.

Preferred characteristics:

- organic top edge where appropriate
- warm surface
- subtle depth
- clear hierarchy
- large touch targets
- minimal typing
- obvious dismissal
- smooth but restrained animation

Avoid over-designed sheets with excessive controls.

---

# 18. Inputs

Inputs should prioritize speed.

Financial entry should feel fast.

For monetary inputs:

- emphasize the amount
- use Courier Prime
- provide appropriate numeric keyboard behavior
- minimize unnecessary fields
- preserve clear labels
- make the primary action obvious

Example conceptual hierarchy:

```text
How much?

₱ 2,450.00

What was it?

Coffee

[ Save ]
```

---

# 19. Buttons

Primary buttons should feel tactile rather than corporate.

Preferred:

- muted teal
- deep teal
- warm cream
- organic radius
- subtle depth
- clear text
- occasional hand-drawn icon

Avoid:

- default Bootstrap-looking buttons
- giant pill buttons everywhere
- excessive gradients
- neon colors
- excessive shadows

---

# 20. Borders

Borders should be used intentionally.

Preferred:

- subtle muted borders
- slightly expressive borders for selected components
- occasional hand-drawn border treatment

Avoid outlining every component.

A screen full of bordered boxes becomes visually sterile.

---

# 21. Shadows

Shadows should communicate physical depth.

Use:

- soft shadows
- low opacity
- occasional small offset shadows

Avoid:

```text
Huge blur
Huge spread
Glow
Neon shadow
```

A Moneo card should feel like:

> **a piece of paper resting on another piece of paper.**

---

# 22. Animation

Animation should add personality, not distraction.

Good:

- small button bounce
- subtle card movement
- handwritten stroke appearing
- gentle sheet movement
- tiny icon reaction
- satisfying save confirmation

Bad:

- constant floating
- excessive parallax
- dramatic page transitions
- bouncing everything
- animations that delay financial entry

Respect reduced-motion preferences.

---

# 23. Personality Details

Moneo may use small unexpected details.

Examples:

```text
Nice. That's recorded. ✦

You're doing alright.

Another one down.

Money moved.

Small steps count.

✓ Saved
```

These should appear selectively.

Do not turn Moneo into a chatbot.

The application should feel **friendly without constantly talking to the user**.

---

# 24. Empty States

Empty states are opportunities for personality.

Instead of:

```text
No transactions found.
```

Prefer something like:

```text
Nothing here yet.

Your first money move is waiting.
```

Add a small doodle or pixel illustration where appropriate.

Do not over-illustrate empty states.

---

# 25. Reports and Charts

Reports should remain readable and data-focused.

Charts may borrow the visual character of:

- hand-drawn graphs
- pixel-art details
- imperfect lines

However, data must remain accurate.

Never distort financial information for aesthetic reasons.

The chart may look handmade.

The underlying numbers must not.

---

# 26. Customization

Moneo should eventually allow users to customize its visual personality.

Customization should focus on **appearance**, not financial behavior.

Potential settings:

```text
Appearance

Theme
  Default
  Warm
  Night
  Paper

Background Texture
  On / Off

Card Style
  Organic
  Simple
  Minimal

Hand-drawn Details
  On / Off

Financial Numbers
  Courier Prime / Alternative
```

The default Moneo experience should remain opinionated.

Customization exists because users should be able to make Moneo feel like theirs.

---

# 27. Customization Boundaries

Users may customize:

- colors
- background texture
- card personality
- decorative elements
- typography preferences where supported
- light/dark appearance

Users should NOT be able to compromise:

- accessibility
- financial semantics
- information hierarchy
- interaction clarity
- touch target requirements
- core navigation
- financial calculations

Customization changes the **skin**, not the application's financial logic.

---

# 28. Responsive Design

Moneo is mobile-first.

Every UI component must work comfortably on small screens.

Prioritize:

1. touchability
2. readability
3. financial information
4. speed
5. visual personality

Do not simply shrink desktop layouts onto mobile.

Design mobile compositions intentionally.

---

# 29. Accessibility

Personality must never compromise accessibility.

Ensure:

- sufficient contrast
- readable font sizes
- accessible touch targets
- keyboard accessibility
- visible focus states
- semantic HTML
- labels for controls
- icons do not communicate meaning alone
- animations respect reduced-motion preferences

Do not use Schoolbell for text that becomes difficult to read.

Do not use pixel textures behind important text.

Do not use muted colors so aggressively that content loses contrast.

---

# 30. Design Anti-Patterns

Avoid these unless explicitly requested:

### Generic fintech

```text
White background
+
blue gradient
+
perfect cards
+
Lucide icons
+
huge dashboard numbers
```

### AI SaaS

```text
Purple gradient
+
glass cards
+
rounded everything
+
3D illustrations
+
floating blobs
```

### Excessive minimalism

```text
White space everywhere
+
tiny gray text
+
no personality
+
no visual identity
```

### Excessive handmade

```text
Random rotations
+
random spacing
+
illegible handwriting
+
inconsistent icons
+
poor alignment
```

Moneo should sit between these extremes.

---

# 31. Moneo's Visual Formula

When designing a new component, think:

```text
                    MONEO

             Human personality
                    +
              Digital clarity
                    +
             Financial nostalgia
                    +
              Tactile depth
                    +
             Muted colors
                    +
            Intentional imperfection
```

Or more simply:

> **Notebook soul + financial precision + playful digital interface.**

---

# 32. Design Decision Priority

When visual decisions conflict, prioritize in this order:

```text
1. Accessibility
2. Usability
3. Financial clarity
4. Product consistency
5. Moneo personality
6. Decoration
```

Never sacrifice financial clarity for visual novelty.

---

# 33. Implementation Rules for AI Coding Agents

Before creating or modifying UI:

1. Read this skill.
2. Read the relevant PRD section.
3. Inspect existing components before creating new ones.
4. Reuse existing design tokens.
5. Reuse existing components when appropriate.
6. Do not introduce a new visual style for a single screen.
7. Do not introduce arbitrary colors.
8. Do not introduce arbitrary fonts.
9. Do not replace the Moneo icon language with a generic icon library without a clear reason.
10. Do not make every component a card.
11. Do not add decorative elements merely because the screen feels empty.
12. Do not remove personality merely because a conventional fintech pattern would be easier.
13. Keep visual imperfection intentional and controlled.
14. Preserve existing UI decisions unless there is a documented reason to change them.

---

# 34. The Moneo Test

Before considering a screen complete, ask:

### Does it feel human?

If it looks like a generic AI-generated dashboard, redesign it.

### Does it feel like Moneo?

The combination of muted colors, organic surfaces, expressive details, and financial typography should be recognizable.

### Are the numbers excellent?

Financial information must remain immediately readable.

### Is the imperfection intentional?

If something looks broken rather than handmade, fix it.

### Is the interface alive?

The screen should have personality without becoming noisy.

### Is it still fast?

Recording money should remain effortless.

---

# 35. Final Principle

> **Moneo should not look perfect.**
>
> It should look intentional.
>
> The interface should feel like someone made it for themselves, then decided to share it with everyone else.

The goal is not to make Moneo look messy.

The goal is to make it feel **human**.