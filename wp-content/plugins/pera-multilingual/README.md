# Pera Multilingual for Pera Investment

Adapted from Pera Property's `pera-multilingual` at `e3615b3bf444a30965de50ee9d1903a886803038`. English is the source language and Turkish is the only translation. The built-in switcher uses the current page, and the plugin stores translations in its own WordPress table.

## Staging and production cutover

1. Audit the deployed TranslatePress configuration and export the translations from a trusted WordPress backup. Inventory the Turkish homepage, company pages, programme archives and detail pages, language links, canonicals, hreflang and any translated slugs. A historical crawl shows translated content at `/tr/about-us/`. A live browser check on 26 December 2026 showed unrelated gambling content at that URL. Establish the source of the unexpected response and verify clean origin and cache responses before production cutover.
2. On a clean staging copy, keep the TranslatePress data and deactivate its routing before activating Pera Multilingual. Its saved strings do not automatically populate the Pera translation table. Transfer approved translations into the corresponding page, programme fields, menu and UI records and verify coverage. Retain existing English and Turkish URLs or add explicit redirects for translated slugs that differ from the originals.
3. Verify English and Turkish content, selectors, canonicals, reciprocal hreflang, form submissions and representative programme pages before switching production.

## Programme translation verification

On staging, use a saved citizenship programme and a saved residency programme with a title, excerpt, populated investment/eligibility fields and pipe-delimited `seo_faq_v2`. Confirm that:

- The editor's Turkish translation queue lists non-empty programme fields, including mixed-case legacy metadata, and reports them current after translation. Media IDs and other unapproved fields must not enter the queue.
- Translation Health includes both programme types; completing a missing programme field there updates the same stored translation.
- The three assigned Investment menus (`primary`, `footer-programmes`, `footer-company`) translate and keep eligible local destinations under `/tr/`; system/external destinations remain unchanged.
- The translated visible FAQ and FAQPage JSON-LD use the same stored questions and answers; the translated meta description is emitted where available. The English originals remain unchanged.

## Turkish IP routing

Enable GeoIP after verifying that the host provides a trusted country signal and that page/edge caches pass eligible navigations through to PHP without storing personalized redirects. For an origin that provides a trusted `GEOIP_COUNTRY_CODE` server parameter, the existing redirect module supports this configuration in `wp-config.php`:

```php
define( 'PERA_ML_GEO_COUNTRY_SOURCE', 'server' );
define( 'PERA_ML_GEO_COUNTRY_SERVER_VAR', 'GEOIP_COUNTRY_CODE' );
define( 'PERA_ML_GEO_CRAWLER_MODE', 'dns' );
define( 'PERA_ML_GEO_CACHE_READY', true );
define( 'PERA_ML_GEO_REDIRECT_ENABLED', true );
```

The GeoIP module also supports a local MaxMind Country database using the locked Composer dependency, or Cloudflare with a verified trusted-proxy configuration. Use the origin's actual country source. Check Turkish and non-Turkish visitor traffic through both origin and cache, the English preference cookie, direct Turkish URLs, and crawler access. GeoIP redirects are temporary. A missing country result keeps the English URL, and an explicit English selection overrides the automatic Turkish default. Disable `PERA_ML_GEO_REDIRECT_ENABLED` to pause GeoIP routing.
