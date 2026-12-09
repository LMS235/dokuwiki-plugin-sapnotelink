# dokuwiki-plugin-sapnotelink

DokuWiki plugin that turns `SAP#1234` into a link to the SAP note.

![Rendered link to an SAP note](images/sapnotelink-plugin.png)

All documentation for this plugin can be found at
https://www.dokuwiki.org/plugin:sapnotelink

Requires DokuWiki 2022-07-31 "Igor" or newer.

> **Announcement:** releases from 2027 on will require DokuWiki 2026-07-14 "Mort" or newer.
> Please update DokuWiki in time; the current release keeps working on older versions.

## Syntax

| Wiki text   | Result                                                         |
|-------------|----------------------------------------------------------------|
| `SAP#1234`  | link to https://me.sap.com/notes/1234                          |
| `sap#1234`  | same, lower case                                               |

- The note number has 1 to 10 digits. Longer numbers are not linked.
- Mixed case (`Sap#1234`) is not linked.
- The link opens in a new window. Other export formats (e.g. ODT) get the plain note number.

## Configuration

| Option                     | Default                    | Meaning                                       |
|----------------------------|----------------------------|-----------------------------------------------|
| `sapnoteurl`               | `https://me.sap.com/notes` | URL of the SAP notes, the note number is appended as `/<number>` |
| `sapnotelink_toolbar_icon` | off                        | show a button in the editor toolbar           |

Older locations of the SAP notes, if needed: `https://launchpad.support.sap.com/#/notes`,
`https://service.sap.com/sap/support/notes`.

## Compatibility

An update must not change pages that work: the same wiki text is linked as before, configuration
and toolbar button are unchanged. Changed on purpose, because it was broken before:

- The configured URL is escaped in the link (characters like `"` broke the page before).
- Export formats besides XHTML get the plain note number (before: nothing).

## Installation

Install the plugin with the extension manager. If you install it manually, make sure it is
installed in `lib/plugins/sapnotelink/` - if the folder is called different it will not work!
See https://www.dokuwiki.org/plugins for additional info on how to install plugins in DokuWiki.

## Changes

### 2026-12-09

- Minimum DokuWiki version 2022-07-31 "Igor"; announcement: "Mort" from 2027 on
- The link text reads "SAP Note 1234" (the image alt text no longer repeats the number)
- All export formats besides XHTML get the plain note number
- Corrected translations (ko, de), clearer setting texts
- Automated tests and GitHub Actions workflow (DokuWiki toolchain)
- GPL 2 `LICENSE` file

### 2026-12-08

- Escaped link output, `rel="noopener noreferrer"`, validated note number
- Current plugin base classes, default URL `https://me.sap.com/notes` (SAP for Me)

### 2022-08-24

- SAP for Me link

### 2016-06-19

- Support for the redesigned ODT plugin
- New default URL (SAP Launchpad)

## License

Copyright (C) Florian Lamml <info@florian-lamml.de>

GPL 2, see the LICENSE file.
