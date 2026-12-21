# BLBB Advisors

Website for a wealth management firm and its charitable foundation.

## How it was built

Hand-coded HTML, CSS and UIkit from the Adobe XD design, then converted to a custom WordPress theme where every page is assembled from ACF Pro flexible-content sections that can be added, swapped and reordered in the editor.

**Tech:** WordPress, PHP, ACF Pro, HTML, CSS, UIkit, JavaScript

## What's here

| Path | What it is |
|---|---|
| `BLBB` | static HTML build (open `index.html`) |
| `wp-theme/blbb` | WordPress theme |

## Run it

**Static version:** open the HTML page listed above in a browser. There is no build step.

**WordPress theme:** Copy `blbb` into `wp-content/themes/` of a WordPress install, install and activate **Advanced Custom Fields PRO** (paid, not included), then activate the theme. Then run Tools > BLBB Setup to add sample content.

## Notes

- Lorem ipsum text and images marked "Placeholder" stand in for client content that is not included here. Forms need a form service or plugin before they send email.
- Left out of this repository: commercial fonts are not included, so text falls back to similar system fonts; the ACF Pro plugin that used to sit in `BLBB/inc/acf` is not included.
