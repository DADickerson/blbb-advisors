# BLBB Advisors — WordPress theme

A classic PHP theme built from the approved static BLBB site (`../../BLBB/`). Every page is assembled from **ACF Pro flexible-content sections**. The team and all news are real WordPress content, so the client never edits HTML.

## Requirements
- WordPress 6.x, PHP 7.4+
- **Advanced Custom Fields PRO**, installed as a plugin (it is not bundled)

## Install
1. Copy `blbb/` into `wp-content/themes/` and activate **BLBB Advisors**.
2. Activate ACF PRO.
3. Go to **Tools → BLBB Setup → Import content**. This imports:
   - the photos into the Media Library
   - all 14 pages with their sections
   - the team, with its 5 groups
   - 11 sample articles and their categories
   - the main and footer menus
   - Site Settings
   
   It also sets Home as the front page and permalinks to "Post name". Running it again is safe, because anything that already exists is skipped.

## Where things are edited
| What | Where |
|---|---|
| Page content | Pages → edit → **Sections**. Add, drag to reorder or remove sections; 21 layouts are available. |
| Team | **Team** in the admin menu. Each person has a name, job title, photo and Order, and is ticked into one or more **Team Groups**. A Team section shows one group per tab. |
| BLBB News | Posts in any category outside **Charitable**. Mark a post "Stick to the top" to feature it in the News hero. |
| Charitable News | Posts in **Charitable** or one of its sub-categories (Stories, Grants, Events). The filter buttons are those sub-categories. |
| Money Notes | Posts in the **Money Notes** category. They get the newsletter masthead; the edition goes in Article Details. |
| Contact details, form recipient, form topics, footer disclosure | **Site Settings** |
| Menus | Appearance → Menus (Main Menu and Footer Columns; each footer column is a top-level item) |

Deep links: `/about/#team-advisors` opens that team tab. `/contact/?subject=careers` pre-selects the form topic.

## Files
- `inc/acf-fields.php`: all field groups, registered in PHP. Field keys follow `field_{group}_{parent}_{name}`.
- `template-parts/sections/*.php`: one template per section layout.
- `inc/post-types.php`: the Team post type and the Team Group taxonomy.
- `inc/forms.php`: the contact form handler (nonce, honeypot, `wp_mail`).
- `inc/seed.php`: the Tools → BLBB Setup importer.
- `assets/css/sections.css`: the static pages' inline styles, gathered in one place.
- `assets/js/site.js`: tabs, the team hash links, the news filter, the community carousel.

## Before launch
- Replace every `[Placeholder]` (search the Pages and Posts screens).
- Add the Client Portal log-in address (Client Portal page → Portal section) and the custodian links.
- Make sure mail sends from the host; an SMTP plugin is recommended.
