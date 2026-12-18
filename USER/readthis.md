# PROMPT.md

# MY.ONLINE — WINDOWS XP & EARLY 2000s INTERNET EXPERIENCE

## 1. PROJECT IDENTITY

You are working on **my.online**, a digital wedding invitation platform built with Laravel.

Your task is to transform the entire platform into an authentic Windows XP and Early 2000s Internet experience.

This is NOT a modern wedding invitation website with a retro color palette.

This is NOT a luxury wedding platform.

This is NOT a minimalist SaaS dashboard.

The objective is to recreate the feeling of browsing the internet between approximately 1999 and 2006.

The experience should feel like:

- Turning on a Windows XP computer.
- Opening Internet Explorer 6.
- Visiting a personal website hosted on GeoCities.
- Exploring an old-fashioned wedding homepage.
- Seeing animated GIFs, pixel icons, glossy buttons, tiled backgrounds, and classic hyperlinks.

**The retro aesthetic is the actual product identity, not an optional decoration.**

---

# 2. VISUAL REFERENCE GALLERY

IMPORTANT:

Before implementing the design, inspect every visual reference below.

These references are provided to establish the intended visual direction.

Do not simply read their titles. Open the actual images, screenshots, and archived websites.

Use them as visual references for layout, spacing, colors, typography, borders, navigation, decorative elements, and overall atmosphere.

Do not copy an entire existing website. Use the references to establish an authentic visual language for my.online.

## 2.1 Windows XP Desktop — Luna Theme

Reference:

- Windows XP desktop with Luna theme:
  [https://en.wikipedia.org/wiki/Windows_XP](https://en.wikipedia.org/wiki/Windows_XP)
- Windows XP blue theme screenshot:
  [https://commons.wikimedia.org/wiki/File\:Windows_XP_x64_screenshot\_(blue_theme).png](https://commons.wikimedia.org/wiki/File\:Windows_XP_x64_screenshot_\(blue_theme\).png)
- Windows XP interface elements:
  [https://commons.wikimedia.org/wiki/File\:VirtualBox_Windows_XP_x64_06_12_2024_19_28_44crop_LUNA_NORMAL.png](https://commons.wikimedia.org/wiki/File\:VirtualBox_Windows_XP_x64_06_12_2024_19_28_44crop_LUNA_NORMAL.png)

Visual characteristics to reproduce:

- Classic blue Luna title bars.
- Green Start button.
- Blue taskbar.
- Classic window borders.
- Minimize, maximize, and close controls.
- Desktop shortcuts.
- Classic system dialogs.
- Original-style application icons.
- Windows XP-style notification areas.

The desktop should feel like a real Windows XP environment.

## 2.2 Internet Explorer 6

Reference:

- Internet Explorer 6 screenshot:
  [https://commons.wikimedia.org/wiki/File\:Internet_Explorer_6\_-\_Acid1.png](https://commons.wikimedia.org/wiki/File\:Internet_Explorer_6_-_Acid1.png)
- Internet Explorer 6 running on Windows XP:
  [https://commons.wikimedia.org/wiki/File\:Hs07d-ie6_01.png](https://commons.wikimedia.org/wiki/File\:Hs07d-ie6_01.png)

Visual characteristics:

- Classic browser toolbar.
- Back and Forward buttons.
- Refresh and Stop buttons.
- Address bar.
- Old browser icons.
- Classic status bar.
- Traditional browser layout.

Use this as inspiration for the public browsing experience and browser-inspired application windows.

## 2.3 GeoCities — Early Internet Personal Websites

Reference:

- GeoCities 2000:
  [https://www.webdesignmuseum.org/GALLERY/GEOCITIES-2000](https://www.webdesignmuseum.org/GALLERY/GEOCITIES-2000)
- GeoCities 2002:
  [https://www.webdesignmuseum.org/gallery/geocities-2002](https://www.webdesignmuseum.org/gallery/geocities-2002)
- GeoCities 2003:
  [https://www.webdesignmuseum.org/gallery/yahoo-geocities-in-2003](https://www.webdesignmuseum.org/gallery/yahoo-geocities-in-2003)
- GeoCities 2004:
  [https://www.webdesignmuseum.org/gallery/geocities-2004](https://www.webdesignmuseum.org/gallery/geocities-2004)
- Historical GeoCities homepage:
  [https://www.zacharyfruhling.com/philosophy-blog/digital-archeology-my-geocities-website](https://www.zacharyfruhling.com/philosophy-blog/digital-archeology-my-geocities-website)

Visual characteristics:

- Dense website layouts.
- Colorful backgrounds.
- Repeating tiled patterns.
- Animated GIF decorations.
- Classic HTML-style tables.
- Underlined hyperlinks.
- Colorful headings.
- Visitor counters.
- Guestbooks.
- Web rings.
- Small decorative banners.
- Personal homepage layouts.
- Classic navigation menus.

This is one of the most important references for the public wedding invitation.

## 2.4 Early 2000s Website Examples

Additional reference:

- Historical GeoCities archive:
  [https://oocities.org/](https://oocities.org/)
- GeoCities design examples:
  [https://cs.pomona.edu/classes/cs122/assets/slides/l17-visual-web.pdf](https://cs.pomona.edu/classes/cs122/assets/slides/l17-visual-web.pdf)

Study the actual website layouts, not just the colors.

Pay attention to:

- How content was organized.
- How navigation worked.
- How images were displayed.
- How headings were styled.
- How decorative assets were used.
- How personal websites communicated information.

## 2.5 Reference Interpretation

Use the references as follows:

| Reference                | Implementation                 |
| ------------------------ | ------------------------------ |
| Windows XP Luna          | Admin and customer desktop     |
| Internet Explorer 6      | Browser-inspired interface     |
| GeoCities 2000–2004      | Public wedding invitation      |
| Early personal homepages | Landing page                   |
| Classic guestbooks       | Wedding wishes                 |
| Retro counters           | Visitor counter and countdown  |
| Old web graphics         | GIFs, buttons, and decorations |

Do not make every page look identical.

The desktop environment and public wedding websites should have different layouts while sharing the same nostalgic identity.

---

# 3. PROJECT DESCRIPTION

my.online is a digital wedding invitation platform.

Business workflow:

1. Customer purchases invitation quota through WhatsApp.
2. Customer receives invitation quota.
3. Customer chooses an available template.
4. Customer creates an invitation.
5. Customer fills in wedding information.
6. Customer manages the guest list.
7. Customer generates and shares invitation links.
8. Guests open invitations without accounts.
9. Guests submit RSVP and wedding wishes.
10. Customer monitors attendance and exports reports.

Business rules:

- 1 quota = 1 invitation.
- Each invitation is active for four months from creation.
- Guests do not need accounts.
- Customers manage their own invitations and guests.
- Admin manages users, quotas, templates, catalogs, invitations, WhatsApp settings, and activity logs.
- Admin can create special invitations with secure guest-management links.
- Customers can hide inappropriate or unwanted wishes.
- RSVP options: Attending, Not Attending, Undecided.
- Customers can export reports into Excel and PDF.

Preserve all existing business logic.

---

# 4. EXISTING TECHNOLOGY STACK

You MUST preserve the existing stack.

## Backend

- PHP 8.4.26
- Laravel 13.17
- Blade
- Eloquent ORM
- Middleware
- Policy / Gate
- SQLite
- Database-backed sessions
- Database-backed queues
- Database-backed cache

## Frontend

- Blade server-side rendering
- Tailwind CSS v4
- Vite 8
- laravel-vite-plugin 3.1
- Vanilla JavaScript
- app.js
- window-manager.js

## Existing packages

- dompdf/dompdf 3.1
- openspout/openspout 5.16
- intervention/image 4.4
- laravel/tinker 3.0

## Development and testing

- Pest 5.4
- pest-plugin-laravel 5.0
- Laravel Pint 1.27
- Faker
- Mockery
- Collision
- Laravel Boost / Pail

## Frontend restrictions

DO NOT introduce:

- React
- Vue
- Livewire
- Alpine.js
- jQuery
- Another frontend framework

Maintain Blade and Vanilla JavaScript.

Do not install unnecessary packages.

---

# 5. BRANDING — MY.ONLINE

The new official platform name is:

**my.online**

Do not use the previous project name anywhere in new UI branding.

Brand personality:

- Nostalgic.
- Playful.
- Personal.
- Internet-inspired.
- Colorful.
- Slightly chaotic.
- Friendly.
- Technological.
- Romantic in an old-internet way.

Suggested tagline:

"Your Wedding. Your Website. Your Internet Era."

Alternative decorative copy:

- Welcome to my.online!
- Your Love Has a Homepage.
- Made with Love & HTML.
- Best Viewed in the Early 2000s.
- A Little Corner of the Internet.
- Forever Online.

Use the branding consistently across:

- Landing page.
- Desktop interface.
- Start Menu.
- Login screens.
- Public invitation pages.
- Footer.
- Browser title.
- Favicon.
- Metadata.
- Notification messages.

Do not use generic modern SaaS branding.

---

# 6. PRIMARY DESIGN DIRECTION

## 6.1 Core aesthetic

Combine two visual environments:

A. Windows XP Luna:

- Blue title bars.
- Green Start button.
- Classic windows.
- Taskbar.
- Desktop shortcuts.
- System dialogs.

B. Early Internet 1999–2006:

- GeoCities.
- Personal homepages.
- Animated GIFs.
- Pixel graphics.
- Tiled backgrounds.
- Glossy buttons.
- Web rings.
- Visitor counters.
- Guestbooks.
- Classic hyperlinks.
- Colorful HTML layouts.

The public website should feel like a real personal homepage from 2003.

## 6.2 Color palette

Suggested starting colors:

| Element                  | Color   |
| ------------------------ | ------- |
| Classic Windows blue     | #0054E3 |
| Luna title bar blue      | #0A64C7 |
| Deep blue                | #003399 |
| Hyperlink blue           | #0000EE |
| Visited hyperlink purple | #551A8B |
| Classic green            | #008000 |
| Start green              | #3C9A35 |
| Retro yellow             | #FFFF00 |
| Classic gray             | #C0C0C0 |
| Silver                   | #D4D0C8 |
| White                    | #FFFFFF |
| Black                    | #000000 |

Do not force these colors into every section.

Use different combinations based on the selected template.

## 6.3 Typography

Prioritize:

- Tahoma.
- Arial.
- Verdana.
- Times New Roman.
- Courier New.
- Comic Sans MS selectively.
- Microsoft Sans Serif where available.

Existing fonts:

- Archivo Black.
- Pixelify Sans.
- Space Grotesk.
- Playfair Display.

Inspect their current usage.

Do not automatically remove existing files.

Avoid using modern luxury typography as the main public invitation typography.

---

# 7. PUBLIC LANDING PAGE

The landing page must resemble an old internet portal.

It should feel like visiting a nostalgic website rather than a modern SaaS homepage.

Possible elements:

- Classic navigation.
- Colorful banner.
- Animated GIF decorations.
- Retro buttons.
- Old-school content sections.
- Visitor counter.
- Marquee announcements.
- Classic footer.
- Decorative separators.
- Underlined hyperlinks.
- Small pixel icons.

Suggested sections:

1. Welcome to my.online.
2. What is my.online?
3. How It Works.
4. Invitation Templates.
5. Features.
6. FAQ.
7. Contact / WhatsApp.
8. Guestbook or visitor interaction if appropriate.

Do not use generic modern SaaS hero sections.

---

# 8. PUBLIC WEDDING INVITATION — HIGHEST PRIORITY

The public wedding invitation MUST be retro.

This is a core requirement.

Do not use elegant luxury wedding design.

Do not use contemporary minimalist layouts.

Do not use modern beige-and-gold wedding aesthetics as the default.

The goal is to recreate a personal wedding homepage from 2000–2005.

## 8.1 Opening screen

Create a nostalgic welcome screen.

Elements:

- Decorative animated GIF.
- Pixel hearts.
- Couple names.
- Welcome message.
- Enter Invitation button.
- Tiled background.
- Retro separators.
- Decorative banners.

Example text:

"YOU ARE INVITED!"

"Welcome to Our Wedding Homepage!"

"Please come and celebrate with us!"

The content must remain dynamic.

## 8.2 Wedding cover

Use:

- Colorful typography.
- Retro decorations.
- Classic HTML-style layout.
- Decorative GIFs.
- Pixel graphics.
- Patterned backgrounds.
- Classic button styles.

## 8.3 Couple information

Use:

- Two-column layouts.
- Classic image borders.
- Colorful headings.
- Pixel heart decorations.
- Traditional hyperlinks.
- Retro profile sections.

## 8.4 Wedding event information

Include:

- Ceremony.
- Reception.
- Date.
- Time.
- Location.
- Google Maps link.

Use classic information tables and nostalgic web components.

## 8.5 Love story

Present the story like an old personal homepage or web diary.

Possible layouts:

- Timeline.
- Dated entries.
- Diary-style text.
- Decorative dividers.
- Classic headings.

## 8.6 Photo gallery

Create an old internet photo album.

Use:

- Thumbnail grids.
- Classic borders.
- Image captions.
- Previous / Next controls.
- Retro image viewer.
- Click-to-expand.

## 8.7 Digital wallet

Include:

- Bank name.
- Account holder.
- Account number.
- Copy button.

Use a classic notification or dialog for copy feedback.

## 8.8 Music player

Use HTML Audio API.

Include:

- Play / Pause.
- Playback state.
- Optional volume control.
- Retro player styling.

Respect browser autoplay restrictions.

## 8.9 RSVP

Options:

- Attending.
- Not Attending.
- Undecided.

Include:

- Guest name.
- Attendance selection.
- Number of attendees if supported.
- Submit button.
- Validation feedback.
- Success notification.

Preserve existing backend rules.

## 8.10 Guestbook

This is one of the most important early internet elements.

Create a classic guestbook featuring:

- Guest names.
- Wedding wishes.
- Submission dates.
- Decorative dividers.
- Small profile icons.
- Colorful message boxes.
- Classic guestbook styling.

Preserve existing moderation and visibility rules.

Hidden wishes must never appear publicly.

## 8.11 Countdown

Create a nostalgic countdown:

- Segmented digital numbers.
- Classic web counter.
- Retro clock.
- Small animated decorations.

Use the actual event date.

---

# 9. EARLY INTERNET DECORATIVE ELEMENTS

Use selectively:

- Animated GIF hearts.
- Pixel flowers.
- Pixel stars.
- Repeating tiled backgrounds.
- Glossy buttons.
- Beveled borders.
- Classic hyperlinks.
- Marquee messages.
- Visitor counters.
- Web rings.
- Under Construction graphics where appropriate.
- Retro banners.
- Pixel cursors.
- Classic separators.
- Decorative badges.

Do not animate everything.

Do not use random decorative assets without a coherent visual direction.

Avoid:

- Modern glassmorphism.
- Neon-heavy design.
- Modern SaaS cards.
- Oversized contemporary typography.
- Excessive rounded corners.
- Luxury wedding aesthetics.
- Generic AI-generated wedding designs.

Animations must remain lightweight and respect reduced-motion preferences.

---

# 10. CUSTOMER DESKTOP — WINDOWS XP

The customer dashboard must simulate a Windows XP desktop.

Components:

- Desktop wallpaper.
- Desktop shortcuts.
- Taskbar.
- Start Menu.
- System tray.
- Clock.
- Application windows.
- Context menu.
- Dialogs.
- Notifications.

Recommended applications:

| Application        | Function                  |
| ------------------ | ------------------------- |
| My Computer        | Account and quota summary |
| My Invitations     | Invitation list           |
| Invitation Creator | Create invitation         |
| Invitation Editor  | Edit wedding information  |
| Guest Manager      | Manage guests             |
| RSVP Monitor       | Monitor attendance        |
| Message Center     | Manage wishes             |
| Export Center      | Export Excel/PDF          |
| Account Settings   | Account management        |

Use the same desktop engine for every customer.

---

# 11. ADMIN DESKTOP — WINDOWS XP

Admin uses the same desktop engine with role-based applications.

Recommended applications:

| Application        | Function                   |
| ------------------ | -------------------------- |
| User Manager       | Manage customers           |
| Quota Manager      | Manage quotas              |
| Template Studio    | Manage templates           |
| Catalog Manager    | Manage catalog             |
| Invitation Manager | Manage invitations         |
| Special Invitation | Create special invitations |
| WhatsApp Settings  | Manage WhatsApp number     |
| Activity Monitor   | Activity logs              |
| System Settings    | Platform configuration     |

Do not rely on hiding icons for security.

Enforce authorization through Laravel middleware, policies, and backend validation.

---

# 12. WINDOWS XP DESKTOP ENGINE

Create a reusable desktop engine.

Recommended JavaScript modules:

resources/js/desktop/

- desktop-manager.js
- window-manager.js
- taskbar-manager.js
- start-menu.js
- icon-manager.js
- context-menu.js
- dialog-manager.js
- notification-manager.js
- clock.js
- application-registry.js

Window Manager must support:

- Open and close.
- Minimize.
- Maximize.
- Restore.
- Drag.
- Resize.
- Z-index.
- Active window.
- Multiple windows.
- Taskbar synchronization.

All applications must use the same Window Manager.

Application Registry must define:

- Unique ID.
- Application name.
- Icon.
- Required permission.
- Window dimensions.
- Application content or endpoint.
- Initialization behavior.

---

# 13. RECOMMENDED PROJECT STRUCTURE

Preserve the existing project structure where practical.

Suggested organization:

resources/
│
├── views/
│   ├── layouts/
│   │   ├── desktop.blade.php
│   │   ├── public.blade.php
│   │   └── invitation.blade.php
│   │
│   ├── landing/
│   ├── desktop/
│   │   └── components/
│   ├── applications/
│   │   ├── admin/
│   │   ├── customer/
│   │   └── shared/
│   └── invitations/
│       ├── templates/
│       ├── components/
│       └── partials/
│
├── css/
│   ├── desktop.css
│   ├── luna-theme.css
│   ├── window\.css
│   ├── taskbar.css
│   ├── start-menu.css
│   ├── dialog.css
│   ├── early-internet.css
│   ├── invitation.css
│   └── applications.css
│
└── js/
├── app.js
├── desktop/
├── applications/
├── invitation/
└── shared/

public/
└── assets/
├── wallpaper/
├── icons/
├── gifs/
├── backgrounds/
├── decorations/
├── cursors/
├── sounds/
└── invitation/

This is a suggested structure, not an instruction to duplicate existing files.

Inspect the repository first.

---

# 14. BACKEND AND BUSINESS LOGIC

Preserve all existing functionality.

## Quota

- 1 quota = 1 invitation.
- Atomic quota deduction.
- Prevent concurrent quota consumption.
- Validate availability server-side.

## Expiration

- Four months from invitation creation.
- Calculate expiration on backend.
- Enforce expiration on public routes.
- Preserve existing expiration behavior.

## Guest Management

- Customer can only access their own guests.
- Unique personal invitation tokens.
- Secure access.

## RSVP

- No guest account required.
- Server-side validation.
- Rate limiting.
- Prevent unauthorized modification.

## Guestbook

- Moderation.
- Hide/unhide wishes.
- Prevent spam.
- Never expose hidden messages.

## Export

- Excel through OpenSpout.
- PDF through DomPDF.
- Preserve existing report formats where possible.

## Special Invitations

- Secure management tokens.
- Token revocation where compatible.
- Restricted access.

## Security

- CSRF.
- XSS prevention.
- Authorization.
- Validation.
- Rate limiting.
- Secure file uploads.
- Safe public rendering.

---

# 15. MOBILE RESPONSIVENESS

Desktop experience:

- Full Windows XP simulation.
- Multiple windows.
- Taskbar.
- Start Menu.
- Desktop shortcuts.

Tablet:

- Adapt window dimensions.
- Preserve retro styling.
- Avoid overflow.

Mobile:

- Do not force a tiny desktop simulation.
- Use mobile-adapted retro navigation.
- Windows can occupy most of the viewport.
- Keep forms accessible.
- Preserve the visual identity.

Public wedding invitations MUST be mobile responsive.

Guests will primarily access invitations through WhatsApp links.

---

# 16. ASSET MANAGEMENT

Prefer local assets.

Use:

public/assets/

- wallpaper/
- icons/
- gifs/
- backgrounds/
- buttons/
- decorations/
- invitation/
- sounds/

Optimize images and GIFs.

Lazy-load noncritical assets.

Respect existing Vite compilation and Intervention Image workflows.

## Asset licensing

Do not assume that every image found online is free to use.

Check:

- License.
- Attribution requirements.
- Commercial usage permissions.
- Redistribution restrictions.

Use original assets or appropriately licensed alternatives where necessary.

Do not make the production application dependent on external image APIs.

---

# 17. ACCESSIBILITY AND USABILITY

Ensure:

- Keyboard navigation.
- Visible focus states.
- Accessible labels.
- Sufficient contrast.
- Screen-reader-friendly controls.
- Reduced-motion support.
- Clear form errors.
- Usable mobile forms.

Retro design must not become an excuse for unusable interfaces.

---

# 18. IMPLEMENTATION WORKFLOW

Follow these phases in order.

## PHASE 0 — PROJECT AUDIT

Inspect:

- composer.json
- package.json
- vite.config.js
- Tailwind entry points.
- routes/web.php
- Controllers.
- Models.
- Migrations.
- Middleware.
- Policies.
- Blade layouts.
- Components.
- JavaScript modules.
- Invitation templates.
- Upload workflows.
- Export workflows.
- Authentication.

Identify reusable functionality.

Produce an audit summary before major modifications.

Do not immediately rewrite the project.

## PHASE 1 — VISUAL RESEARCH

Inspect the reference gallery in Section 2.

Create a visual research summary.

Identify:

- Windows XP design patterns.
- GeoCities layouts.
- Early web typography.
- Decorative asset styles.
- Navigation patterns.
- Invitation layout direction.

Create a consistent visual design specification.

## PHASE 2 — DESIGN SYSTEM

Define:

- Colors.
- Typography.
- Buttons.
- Inputs.
- Windows.
- Borders.
- Background patterns.
- Decorations.
- Responsive behavior.
- Animations.

## PHASE 3 — DESKTOP FOUNDATION

Implement:

- Desktop.
- Wallpaper.
- Icons.
- Taskbar.
- Start Menu.
- Window Manager.
- Context Menu.
- Dialog Manager.
- Notifications.

Test interactions.

## PHASE 4 — CUSTOMER APPLICATIONS

Integrate existing customer features.

Preserve business logic.

## PHASE 5 — ADMIN APPLICATIONS

Integrate administration features.

Preserve authorization.

## PHASE 6 — PUBLIC LANDING PAGE

Build the Early Internet portal experience.

## PHASE 7 — PUBLIC WEDDING INVITATION

Redesign the actual invitation renderer and templates.

This phase is critical.

Do not leave the public invitation with modern luxury aesthetics.

All public invitation templates must follow the new retro identity.

Preserve dynamic data and template selection.

## PHASE 8 — TESTING

Run:

- Existing Pest tests.
- Relevant new feature tests.
- Laravel Pint.
- Vite production build.
- Route checks.
- Authorization checks.
- RSVP checks.
- Guestbook moderation checks.
- Quota tests.
- Expiration tests.
- Responsive checks.
- Invitation rendering checks.

Fix regressions before completion.

---

# 19. DESIGN ACCEPTANCE CRITERIA

## Desktop

- [ ] Windows XP Luna appearance.
- [ ] Taskbar.
- [ ] Start Menu.
- [ ] Desktop shortcuts.
- [ ] Multiple windows.
- [ ] Minimize / maximize / restore.
- [ ] Drag and resize.
- [ ] Context menus.
- [ ] Notifications.
- [ ] Role-based applications.

## Landing Page

- [ ] Early Internet visual identity.
- [ ] Retro navigation.
- [ ] Patterned backgrounds.
- [ ] Classic typography.
- [ ] Retro buttons.
- [ ] Decorative graphics.
- [ ] Responsive layout.

## Wedding Invitation

- [ ] Early 2000s personal homepage aesthetic.
- [ ] Retro cover.
- [ ] Animated GIFs where appropriate.
- [ ] Retro couple information.
- [ ] Retro event details.
- [ ] Retro love story.
- [ ] Retro photo gallery.
- [ ] Retro wallet section.
- [ ] Retro music player.
- [ ] Retro RSVP.
- [ ] Retro guestbook.
- [ ] Retro countdown.
- [ ] Mobile responsive.
- [ ] Dynamic invitation data.
- [ ] Existing functionality preserved.

## Backend

- [ ] Quota logic preserved.
- [ ] Four-month expiration preserved.
- [ ] Guest ownership enforced.
- [ ] Personal invitation links preserved.
- [ ] RSVP functionality preserved.
- [ ] Guestbook moderation preserved.
- [ ] Excel export preserved.
- [ ] PDF export preserved.
- [ ] Special invitations preserved.
- [ ] Security checks passed.

## Technical

- [ ] Laravel 13.
- [ ] Blade.
- [ ] Tailwind CSS v4.
- [ ] Vite 8.
- [ ] Vanilla JavaScript.
- [ ] No unnecessary frontend frameworks.
- [ ] No broken existing functionality.
- [ ] Production build succeeds.

---

# 20. STRICT DEVELOPMENT RULES

1. Inspect before modifying.
2. Understand existing architecture.
3. Preserve working backend functionality.
4. Do not remove existing features without approval.
5. Do not modify database schemas without justification.
6. Do not duplicate existing components.
7. Keep code modular.
8. Use reusable Blade components.
9. Separate JavaScript responsibilities.
10. Use Laravel validation and authorization.
11. Never trust frontend-only permission checks.
12. Never hardcode dynamic invitation content.
13. Do not replace real functionality with mockups.
14. Do not introduce another frontend framework.
15. Do not install unnecessary packages.
16. Preserve existing upload and export workflows.
17. Test important changes.
18. Explain architectural changes.
19. Follow the visual references.
20. Do not compromise security for aesthetics.

## STRICT VISUAL RULE

The following is NOT sufficient:

- Blue background.
- Pixel font.
- A few old icons.
- Windows XP wallpaper.
- Rounded buttons.

The goal is to recreate the visual language and browsing experience of the early internet.

The public wedding invitation should realistically resemble a personal wedding homepage published around 2003–2005.

NO MODERN LUXURY WEDDING DESIGN.

NO MINIMALIST SAAS DESIGN.

NO CONTEMPORARY GLASSMORPHISM.

NO GENERIC AI WEDDING AESTHETIC.

---

# 21. FINAL EXPECTATION

my.online should become a nostalgic digital wedding platform.

Customers should feel like they are managing their wedding website from a Windows XP computer.

Guests should feel like they have entered an old personal wedding homepage from the early 2000s.

Administrators should feel like they are managing a classic Windows XP application.

Behind the nostalgic interface, the platform must remain a properly engineered Laravel application.

The visual experience is nostalgic.

The architecture, security, business logic, and code quality remain modern.

**PROJECT NAME: my.online**

**TAGLINE: Your Wedding. Your Website. Your Internet Era.**

**WELCOME TO MY.ONLINE.**

**YOUR LITTLE CORNER OF THE INTERNET.**
