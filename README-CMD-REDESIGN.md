# CMD redesign notes

The regional homepages remain editable in WordPress through Visual Composer.

## Editing contract

- Pages `304` (Kirzhach) and `384` (Aleksandrov) keep their content in WordPress; the theme does not hard-code their copy, links, services, promotions, images, or map data in PHP templates.
- The redesign is a presentation layer: `css/cmd-modern.css` styles the rendered markup and `js/cmd-modern-home.js` adds CSS hook classes based on editable headings.
- Visual Composer rows, columns, text, buttons, images, and the Betheme elements exposed through the VC integration remain editable from the page editor.
- Front-end-editor controls are intentionally kept above redesign layers; the JS re-applies presentation hooks after dynamic VC row updates without replacing content.
- Regional differences must stay in the page data. Theme code should not duplicate Kirzhach/Aleksandrov factual content.

## Safe content changes

Editors can continue changing section text, service cards, links, promotions, media, and map embeds in Visual Composer. If a major section heading is renamed, its semantic styling hook may need a corresponding pattern update in `js/cmd-modern-home.js`.

## Scope

The regional-home presentation is scoped by the `cmd-regional-home` class added only for page IDs `304` and `384`. Production `main` remains unchanged until the redesign pull request is explicitly merged.