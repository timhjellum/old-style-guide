# @eia/global: styles and scripts for eia.gov

This repo builds the CSS and JavaScript bundles used on the live EIA website. The first half of this readme explains how to work with it. The second half records the findings and changes from the December 2026 cleanup.

**Contents**

- [Quick start](#quick-start)
- [Deploying](#deploying)
- [Folder layout](#folder-layout)
- [Bundles](#bundles)
- [How to](#how-to)
- [Rules to keep](#rules-to-keep)
- [December 2026 cleanup](#december-2026-cleanup)
- [Known issues and next steps](#known-issues-and-next-steps)

## Quick start

You need Node 14.15 or later.

```
npm install
npm run build        # every bundle
npm run global       # one bundle
```

To build several bundles at once, name them:

```
npx webpack --config src/build-scripts/webpack.bundles.js --env only=global,aeo
```

To try a build without touching the files in the repo, add `--output-path` with a scratch folder.

Built files go to `styles/`, `scripts/` and `fonts/` next to `package.json`. The two outlooks page navigation bundles go outside the repo, to `../outlooks/aeo/` and `../outlooks/ieo/`.

> **As of December 31, 2026, the built files in `styles/` and `scripts/` are older than the source.** Run a full build before deploying.

## Deploying

1. Upload `images/icons/` to `/global/images/icons/` on the server **first**. The new CSS points to these files, so icons are missing without them.
2. Run a full build and upload **all** the CSS files together. The section stylesheets take colors and font sizes from `global.min.css`, so mixing old and new files can lose some of them.
3. Upload `global.min.js` with the CSS. The menu's closing fade needs both.
4. Update the `?v=` numbers in the page templates so browsers fetch the new files.
5. Check a few live pages (see [What to check after deploying](#what-to-check-after-deploying)).

How pages load the CSS, from a sample of 15 live pages on December 31, 2026:

| Pages | Stylesheets |
|---|---|
| Most pages | `global.min.css` for screens, `global.print.min.css` for print |
| Homepage, AEO, IEO, open data | The same, plus their own stylesheet for screens |
| Reports | The same, plus `reports.min.css`, which has no media setting and so also applies in print |
| Older pages, such as STEO and manufacturing consumption | `eia-styles.min.css` with `screen.css`, `EIA_global.css` and older print files, without `global.min.css` |

## Folder layout

```
images/icons/          SVG icon files, served from /global/images/icons/
styles/ scripts/ fonts/   built files
src/build-scripts/
  webpack.bundles.js   the one webpack config, with the list of bundles
  entries/             one JavaScript entry file per bundle
src/assets/scripts/modules/   JavaScript modules
src/assets/styles/     all the LESS (see below)
```

Inside `src/assets/styles/`:

| Folder | What goes in it | Where it was before |
|---|---|---|
| `bundles/` | One import list per built stylesheet | `global.css` and each theme's `imports.css` |
| `base/` | Variables, mixins, keyframes, reset, accessibility | `base/` |
| `icons/` | Icon classes | `base/icons/`, `modules/icons.less` |
| `layouts/` | Grid, flex, spacing, columns | `layouts/`, `theme/columns/` |
| `components/` | Tabs, forms, tables, lists, accordions, page navigation, dropdowns, messages | `modules/`, `theme/tabs`, `tables`, `lists`, `accordions` |
| `site/` | Header, footer, mega menu, search panel, modals | `header-footer/` |
| `pages/` | Styles for one page or section only | `l2/`, `theme/homepage`, `reports`, `aeo`, `ieo`, `sas` and others |
| `vendor/` | Fancybox and jQuery UI | `fancybox.css`, `theme/jquery-ui/` |
| `unused/` | Files no bundle imports, kept under their old paths | Spread across the old folders |

## Bundles

There are 21 bundles, listed in `src/build-scripts/webpack.bundles.js`. Each one builds a script and a stylesheet.

| Bundle | Command | Stylesheet |
|---|---|---|
| global | `npm run global` | `global.min.css` |
| legacy | `npm run legacy` | `eia-styles.min.css` |
| print | `npm run print` | `global.print.min.css` |
| reports | `npm run reports` | `reports.min.css` |
| homepage | `npm run h` | `global.homepage.min.css` |
| opendata | `npm run opendata` | `global.opendata.min.css` |
| aeo | `npm run aeo` | `global.aeo.min.css` |
| ieo | `npm run ieo` | `global.ieo.min.css` |
| outlooks | `npm run outlooks` | `global.outlooks.min.css` |
| aeo-page-nav | `npm run aeop` | `../outlooks/aeo/styles/global.ieo-nav.min.css` |
| ieo-page-nav | `npm run ieop` | `../outlooks/ieo/styles/global.ieo-page-nav.min.css` |
| page-nav | `npm run pagenav` | `global.page-nav.min.css` |
| page-nav-nested | `npm run pnn` | `global.page-nav-nested.min.css` |
| page-nav-offset | `npm run pno` | `global.page-nav-offset.min.css` |
| sas | `npm run sas` | `global.sas.min.css` |
| mecs | `npm run mecs` | `global.mecs.min.css` |
| table | `npm run tables` | `global.table.css` |
| beta | `npm run beta` | `global.beta.min.css` |
| international | `npm run international` | `global.international.min.css` |
| style-guide | `npm run styleguide` | `style-guide.min.css` |
| navigator | `npm run navigator` | None, script only |

`page-nav`, `page-nav-nested` and `page-nav-offset` share one entry file and produce the same code under three names.

## How to

### Use a color, size or weight

Use a CSS custom property:

```less
color: var(--eia-blue);
font-size: var(--med);
font-weight: var(--700);
```

| What | Where it is defined |
|---|---|
| Colors, layout, tabs, select, dropdown | `base/variables/custom-properties.less` |
| Font sizes: `--xxsm` 11px, `--xsm` 12px, `--sm` 13px, `--med` 14px, `--lrg` 15px, `--xlrge` 16px | `base/variables/font-sizes.less` |
| Font weights: `--100` to `--900` | `base/variables/font-styles.less` |

Media queries can't use CSS variables, so write breakpoints as plain pixel values. The main ones are 480, 600, 801 and 1025 pixels (`min-width`), with 1 pixel for the base styles.

### Use an icon

```less
&:before {
    .icon-file('menu/coal');
}
```

This loads `/global/images/icons/menu/coal.svg`, centered and not repeated. Set the size on the same element.

### Add an icon or a new color of one

1. Save the SVG in the right folder in `images/icons/`: `menu`, `social`, `general`, `file-types`, `open-data`, `reports` or `logos`.
2. For another color, copy the file, change its fill and add the color to the name, such as `coal-black.svg`.
3. Upload it to `/global/images/icons/` before the CSS that uses it.

The old LESS version of each converted icon is in `unused/icons/inline-icon-mixins.less`.

### Add an animation

Put the keyframes in `base/mixins/keyframes.less`.

### Add a stylesheet to a bundle

Import it in the matching file in `bundles/`. Order matters, because later files override earlier ones.

### Add a bundle

Add an entry file in `src/build-scripts/entries/` and a line in `BUNDLES` in `webpack.bundles.js`.

## Rules to keep

- **Don't remove styles because they look unused.** Pages outside this repo may depend on them.
- **`components/carousels/shared.less` and `multi.less` are empty on purpose.** Don't restore them.
- **`base/forms.less` holds only the element defaults and `.link-button`.** They must load before the spacing classes. All other form styles are in `components/forms/`.
- **`pages/natural-gas/imports` loads first in `bundles/global.less`.** Its styles have always come out at the top of the built file.
- **`eia-tabs` loads before `eia-flat-tabs`,** and both load after `tabs/tabs`.
- **The print and reports bundles import the variables themselves.** `global.min.css` is linked for screens only, so its variables don't reach printed pages.
- **The older `.select-dropdown-menu` and `.tab-and-select` keep their own `--select-*` values,** set with `:is()` in `base/mixins/select-dropdown-menu.less`. A plain class selector there would make LESS copy the rules into other places.
- **Icons are background images, not CSS masks.** A mask would also hide the borders on the menu icons.

## December 2026 cleanup

### Results

Sizes compare the built files that were in the repo before the cleanup with a build of the current source.

| File | Before | After | Gzipped before | Gzipped after |
|---|---|---|---|---|
| `global.min.css` | 586 KB | 355 KB | 113 KB | 51 KB |
| `reports.min.css` | 1,148 KB | 145 KB | 280 KB | 19 KB |
| `eia-styles.min.css` | 489 KB | 208 KB | 94 KB | 30 KB |
| `global.print.min.css` | 443 KB | 140 KB | 87 KB | 20 KB |
| `global.page-nav.min.css` (and its two copies) | 211 KB | 53 KB | 54 KB | 7 KB |
| `global.opendata.min.css` | 171 KB | 52 KB | 21 KB | 7 KB |

The other stylesheets were already under 25 KB and changed by less than 2 KB.

### What the review found

- **Icons were the biggest cost.** Inline SVG code made up 48% of `global.min.css`.
- **One icon was most of the reports file.** The geography filter icon in `reports.min.css` was 819 KB by itself.
- **Several bundles no longer built.** They imported files that had been deleted or renamed, and the installed css-loader version didn't match the config.
- **Form styles were duplicated.** 722 of the 798 declarations in `base/forms.less` were repeated in `modules/forms.less`.
- **Removing duplicates saves little in the built file.** The minifier already merged most repeats, so 32 KB less source took only about 5 KB off `global.min.css`.
- **Some bundles overlap.** Before the cleanup, 93% of page-nav, 78% of opendata and 95% of legacy was also in global. Legacy pages don't load `global.min.css`, so they need their own copy.
- **Some classes were not seen in use.** They did not appear on 214 sampled eia.gov pages, but the sample missed pages that build their markup in the browser. They were all kept.

### What changed

| Commit | Change |
|---|---|
| `43048e6` | Builds fixed, duplicates merged, new tab, select and dropdown components, first SVG icons |
| `6d4ff4a` | Styles folder reorganized |
| `18a8e18` | Remaining large icons moved to SVG files |
| `2844e7e` | Six bugs fixed |
| `ee2010f` | LESS variables replaced with CSS custom properties |

**Builds**

- All 21 bundles compile, with either css-loader 3 or 6.
- Section bundles share one file of variables and mixins, `base/shared.less`.
- Missing source files for mecs, ieo, page-nav, style-guide and international were restored from git.
- The `l-ng` bundle was dropped, because its CSS and script were both empty.

**Duplicates merged**

- `base/forms` and `modules/forms`
- The basic table icons and the table icons
- The `.eia-button` rules, which were output twice
- The old `theme/tabs/eia-tabs.less`, replaced by `components/tabs/eia-tabs.less`
- The Fancybox keyframes, now only in the keyframes file

**Components added**

- `components/tabs/eia-tabs.less`, `eia-flat-tabs.less` and `eia-nested-flat-tabs.less`
- `components/eia-select.less`
- `components/eia-dropdown-menu.less`

**Icons**

- There are 134 SVG files in `images/icons/`.
- Arrows, checkmarks and other icons under about 500 characters stay in the CSS, because a separate request would cost more than it saves.

**Variables**

- About 770 uses of LESS variables became CSS custom properties.
- LESS colors remain in `base/variables/colors.less` for the small icons drawn inside the LESS files, because a CSS variable can't reach into those. The files in `unused/` and the jQuery UI date picker file also use them.

### Bugs fixed

| Bug | Fix |
|---|---|
| The mega menu overlay never faded out | Corrected the keyframe name. `mega-menu.js` now adds a `closing` class during the fade |
| Modal fades didn't run | `modals.less` now uses the real animation names |
| `dropdown.js` threw an error on pages with `.dropdown-container.js`, which also stopped jQuery UI, accordions and numbered lists | It now runs its own code |
| Pressing Escape, or closing the menu, jumped the page to the top | The page keeps its place |
| `--xlrg` was misspelled in the header, aeo, ieo and beta banner styles | Now `--xlrge` (16px) |
| The natural gas styles shipped as uncompiled LESS | They now compile |

### What looks different

- The mega menu background and the modals now fade.
- Text that used `--xlrg` is now 16px where it was inheriting another size.
- Most printed text is dark grey instead of black, and some print accent colors now appear. The print file already asked for these colors, but the variables were missing.

### How it was checked

- The reorganization was checked by comparing builds before and after. The CSS and scripts came out the same.
- For the icons, Chrome drew the old and new versions for the main bundles, and there was no visible difference.
- For the variables, Chrome compared the computed styles of test elements built from the selectors in each changed bundle. Screen styles matched.
- The menu, dropdown and modal fade-in were tested on a small test page. The modal fade-out was not seen running.
- **None of this has been tested on live eia.gov pages.**

### What to check after deploying

- Mega menu: open it, close it, press Escape, and look at the icons
- A page with a `.dropdown-container.js` dropdown, including any accordions and numbered lists on it
- A page with a modal or image gallery
- The reports page, including its filter icons
- A natural gas page
- The AEO and IEO pages
- One older page, such as STEO
- Print preview on a regular page and on the reports page

## Known issues and next steps

- **Rebuild the files in `styles/` and `scripts/`.** They are older than the source.
- **Redraw the reports geography icon.** `images/icons/reports/filters-geography.svg` is still 694 KB.
- **Check projects that install this package.** It publishes `src/assets/styles`, so imports that use the old paths will break.
- **The older select has a hover color that doesn't work.** `rgba(var(--eia-blue), 0.1)` in `base/mixins/select-dropdown-menu.less` is not valid CSS.
- **`--select-drop-color-focus` is used but never defined.**
- **The keyframes still have `-webkit-` and `-moz-` versions.** Current browsers don't need them.
