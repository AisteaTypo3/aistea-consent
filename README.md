# aistea/aistea-consent

Editor-first consent management extension for TYPO3 v14.

The package is intentionally scoped as a clean foundation:
- simple backend configuration for editors
- preset-based service activation
- no free-form low-level script configuration in the editor

## Current scope

- consent settings record per TYPO3 site
- inline service activations based on predefined presets
- localized TCA labels and descriptions
- preset registry for common services such as YouTube, Vimeo, Maps and analytics tools
- frontend banner and preferences modal
- consent storage in cookie or local storage
- frontend UI in German and English
- preset-based runtime for blocked scripts, iframes and placeholders

## Editor-first approach

Editors should usually only:
1. open the consent settings record
2. adjust the banner text
3. add or enable prepared service presets
4. save

Technical details such as host matching, script strategies or service loader logic stay in code, not in the editor UI.

## Data model

### Consent Settings

One main record per site:
- title
- site identifier
- banner text content
- consent version
- reopen button
- theme
- active service presets via inline children

### Service Activation

Lightweight child record:
- preset key
- enabled state
- optional custom title
- optional custom description
- optional custom privacy URL

## Included presets

- YouTube
- Vimeo
- Google Maps
- Matomo
- Google Analytics 4
- Google Tag Manager
- reCAPTCHA
- Friendly Captcha
- Spotify
- SoundCloud
- Calendly
- HubSpot
- Hotjar
- Meta Pixel
- LinkedIn Insight Tag

## Backend structure

Tabs in the settings record:
- General
- Banner
- Services
- Options
- Advanced

The service child record is intentionally much smaller and avoids direct script configuration.

## Frontend integration

### Blocked scripts

Use blocked script tags and let the consent runtime load them after approval:

```html
<script
  type="text/plain"
  data-consent-service="ga4"
  data-consent-src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXX"
  async
></script>
```

Inline scripts are also supported:

```html
<script type="text/plain" data-consent-service="matomo">
  window._paq = window._paq || [];
  window._paq.push(['trackPageView']);
</script>
```

### Blocked iframes and embeds

Render external embeds without `src` and move the URL into `data-consent-src`:

```html
<iframe
  data-consent-service="youtube"
  data-consent-src="https://www.youtube-nocookie.com/embed/example"
  data-consent-blocked="1"
  width="560"
  height="315"
></iframe>
```

Optional placeholders can be shown until a service is approved:

```html
<div data-consent-service="youtube" data-consent-placeholder-for="youtube">
  This content becomes available after consent.
</div>
```

### Category-dependent blocks

Hide or show markup based on a consent category:

```html
<div data-consent-requires="analytics" hidden>
  Analytics-dependent content
</div>
```

## v1 status

Implemented in v1:
- editor-managed site configuration
- first and second consent layer
- persistent reopen button
- German and English frontend labels
- preset-based service metadata
- runtime for approved scripts and iframes

Still intentionally out of scope for v1:
- server-side consent logging
- backend preview renderer
- auto-rewriting already rendered third-party embeds without consent attributes
