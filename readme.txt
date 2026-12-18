=== HUP - Campos SEO con IA ===
Contributors: hazmeunapagina
Tags: seo, ai, openai, gemini, woocommerce
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Fill in your products and posts with AI: descriptions, tags, alt text and SEO fields, written to rank. Spanish-language admin interface.

== Description ==

HUP - Campos SEO con IA connects your WordPress site to OpenAI or Google Gemini to write the fields you usually leave half-finished: the product description, the post excerpt, the tags, the alt text of the featured image, and the SEO and social fields — title, meta description, focus keyword and Open Graph.

Where each one is written depends on your site, not on the plugin. If you run RankMath, Yoast SEO, All In One SEO, SEOPress, The SEO Framework or Slim SEO, it is detected automatically and the text goes into their fields. If you run none, the plugin stores the text in its own fields and prints the meta tags itself. What the AI adds is the text: written in your language, for your country, with the keyword where it belongs.

**Please note:** the plugin's admin interface and its AI prompts are in Spanish. This readme is in English as required by WordPress.org, but the plugin is aimed at Spanish-speaking site owners.

**What it does**

* Fills in every field it can write with AI: long description, short description or excerpt, tags, alt text of the featured image, SEO title, meta description, focus keyword and the Open Graph title and description.
* Creates complete blog posts from a topic, with a choice of tone and length.
* Improves existing posts, with a preview before the changes are applied.
* Scores each piece of content from 0 to 100 based on how complete it is, and explains which fields count and which are missing.
* Scans your whole catalogue to recalculate those percentages without spending any AI credit.
* Lets you edit any field by hand from a modal, including your SEO plugin's fields.

**The score and your SEO plugin**

If you use RankMath, Yoast SEO, All In One SEO, SEOPress, The SEO Framework or Slim SEO, the plugin detects it on its own, writes into the fields that plugin has and scores them alongside the native ones. The SEO Framework has no focus keyword, and Slim SEO only has a title and a meta description, so those fields are skipped there. If you don't use any, it writes into its own fields, prints the meta tags itself and scores what applies. Either way, nothing is held back and 100% is reachable.

**Other features**

* A business profile that steers every text: site type (online store, services, fully digital business or blog), industry, audience, differentiators, delivery mode and geographic scope. A local business gets its city in titles and keywords; a national, international or online one gets keywords without a location.
* Generation log with tokens and costs, with configurable automatic pruning.
* Cost calculator by model and volume.
* Customisable prompts with dynamic variables.
* API keys encrypted with AES-256-CBC.

**Supported AI providers**

* OpenAI: GPT-6 Luna, GPT-6.1 Terra, GPT-6.2 Sol, GPT-6.3 Astra
* Google: Gemini 3.5 Flash-Lite, Gemini 3.8 Flash, Gemini 4 Hydrogen, Gemini 4 Carbon

**Important:** this plugin relies on external AI services to work. See the "Third-Party Services" section below for what data is sent and to whom.

Developed with the assistance of AI tools under direct human supervision.

== Installation ==

1. Upload the `hup-campos-seo-con-ia` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Go to **WooCommerce → HUP - SEO con IA → Configuración** (or **Tools → HUP - SEO con IA** if WooCommerce is not active).
4. Select your AI provider and enter your API key.
5. Click "Probar conexión" (Test connection) and then "Guardar clave y modelo" (Save key and model).

== Third-Party Services ==

This plugin **requires** an external artificial intelligence service in order to generate content. Without a configured API key, the generation features do not operate.

**When data is sent**

Only when an administrator manually triggers an action in the plugin: generating the SEO of a piece of content, creating a post, improving a post, or testing the API key connection. The plugin does **not** send anything automatically, on a schedule, or in the background, and it sends nothing from the site's front end.

**What data is sent**

From the selected content: title, the text of its content or description (up to 2,000 characters when generating SEO, and up to 12,000 when improving a post), category and, for WooCommerce products, SKU, price and attributes. It also sends the business profile you define in the plugin (site type, industry, description, target audience, differentiators, geographic scope, area and delivery mode), plus the country and language.

Every request asks the provider not to store it (`store: false`). This matters for Google Gemini, which since October 2026 stores requests by default for new paid-tier projects. Anything a provider keeps on its own terms (for example, for abuse monitoring) is governed by its policies.

No personal user data, WordPress credentials, email addresses, or WooCommerce customer or order data is sent.

**To which services**

*OpenAI* — used when you select OpenAI as the provider. Data is sent to `https://api.openai.com/v1/chat/completions`.

* Terms of use: https://openai.com/policies/terms-of-use
* Privacy policy: https://openai.com/policies/privacy-policy

*Google Gemini* — used when you select Google as the provider. Data is sent to `https://generativelanguage.googleapis.com/v1beta/models/`.

* API terms: https://ai.google.dev/gemini-api/terms
* Privacy policy: https://policies.google.com/privacy

**About API keys and your data**

API keys are provided by the user and registered in their own account with each provider: they are **not bundled with the plugin**. They are stored encrypted with AES-256-CBC in your own database.

The plugin does not send data to any servers of its own, nor to any third party other than the AI provider you select, and it keeps no copies of your content outside your own WordPress database.

By using this plugin you accept the terms of the AI provider you configure. The cost of API usage is the user's responsibility.

== Frequently Asked Questions ==

= Which fields does the AI fill in? =

Every field it knows how to write: the product's long description, the short description or excerpt, the tags, the alt text of the featured image, the SEO title, the meta description, the focus keyword and the Open Graph title and description. On a post it does not touch the article body when generating SEO: rewriting it is what the "Mejorar" (Improve) action is for.

By default, "Generar SEO" (Generate SEO) only fills the fields that are empty and only asks the AI for those, so nothing you wrote is replaced. If you want it to rewrite existing text too, enable "Sobrescribir" under **Configuración → Sitio y Prompts**.

Where they are written depends on your setup: into your SEO plugin's fields if you have one, or into the plugin's own fields if you don't, in which case it prints the meta tags itself. You can also edit any of them by hand from the modal.

= Do I need WooCommerce to use this plugin? =

No. WooCommerce is optional. Without it, the plugin works for blog posts. The Products section requires WooCommerce to be active.

= Which SEO plugin do I need? =

None is required. The plugin automatically detects RankMath, Yoast SEO, All In One SEO, SEOPress, The SEO Framework and Slim SEO. With no SEO plugin active it runs in native mode: it uses the WordPress and WooCommerce fields and outputs the meta tags itself.

= The meta tags appear twice on my site =

In native mode the plugin prints the title, meta description and Open Graph tags. It skips any of them that the Bricks theme already prints: Bricks Open Graph tags (unless they are turned off in Bricks → Settings → General) and the title or description set in a page's Bricks SEO settings. If another theme or plugin also prints them, turn off this plugin's output with a filter:

`add_filter( 'hcsai_output_meta_tags', '__return_false' );`

The filter receives the part (`title`, `description` or `open_graph`) and the post ID, so you can turn off only one of them. The fields are still generated and saved.

= Why doesn't my score reach 100? =

Because a field is missing. Click the percentage on any row and you will see the breakdown: which fields are being measured on your installation, which are complete, which are partial, and how much each one contributes. Anything still missing can be written there by hand, and it counts the same.

= Can I generate SEO for many products at once? =

This version generates SEO for one piece of content at a time, using the "Generar SEO" button on each row. The score scan does go through the whole catalogue, but it uses no AI: it only re-reads the fields that already exist and recalculates the percentages.

= Where do I get an API key? =

* OpenAI: https://platform.openai.com/api-keys
* Google Gemini: https://aistudio.google.com/app/apikey

= Are API keys stored securely? =

Yes. API keys are encrypted with AES-256-CBC using your WordPress AUTH_KEY before being saved to the database.

= What happens to my data when I uninstall the plugin? =

Uninstalling removes the configuration options, the log table, the temporary cache and the metadata generated by the plugin. API keys are **kept** by default, so that reinstalling does not force you to paste them again. If you would rather delete those too, tick the "Eliminar también las API keys al desinstalar" box under **Configuración → API y Modelo** before uninstalling.

== Changelog ==

= 1.3.0 =
* Changed: the "Otros plugins HUP" section is now called "Más de HUP". It opens with a table comparing the free plugin and the Pro add-on, followed by the other free HUP plugins.
* New: when the Pro add-on is active, the panel header says "HUP - Campos SEO con IA Pro" with a PRO badge, and the sections it adds are marked PRO in the menu.
* New: `hcsai_pro_estado` filter, used by the add-on to tell the panel that it is active and the state of its license. The free plugin does not check licenses.
* Changed: HUP admin design system updated to 1.5.0.

= 1.2.2 =
* Changed: the "Completar" action is now called "Generar SEO" (Generate SEO): the button on each row, its result notice, its card in Configuración and the panel descriptions.

= 1.2.1 =
* Changed: Gemini 4 Argon, retired by Google on December 15, 2026, is replaced by Gemini 4 Carbon.
* New: Gemini 4 Hydrogen is available.
* Changed: GPT-6.1 Sol is replaced by GPT-6.2 Sol (same price), and GPT-6 Astra by GPT-6.3 Astra (lower price).
* Fixed: a site set to a retired model now switches to its direct replacement instead of the cheapest model, and Configuración shows the model actually in use.
* Fixed: with Gemini, every requested field is now filled in. Before, Gemini could leave the long and short descriptions or the social description empty.
* Fixed: the notice for an API key that can no longer be read is displayed as a single paragraph.
* Updated: prices per token for the cost log.

= 1.2.0 =
* Changed: the panel now lives under WooCommerce → HUP - SEO con IA, or under Tools when WooCommerce is not active. Existing links keep working.
* New: SEOPress, The SEO Framework and Slim SEO are detected, and the generated fields are written into theirs.
* New: with the Bricks theme, meta tags that Bricks already prints are no longer repeated. The `hcsai_output_meta_tags` filter turns off the plugin's own output.
* New: "Otros plugins HUP" section, listing the other free HUP plugins with a link to WordPress.org.
* Improved: the score scan runs in batches of 25 and can be stopped.
* Improved: "Mejorar post" can search every published post, not only the 100 most recent.
* Improved: closing the edit window with unsaved changes asks for confirmation.
* Improved: the Dashboard shows the month's cost in Chilean pesos and dollars, and its indicators no longer leave a gap.
* Improved: row buttons stay on one line, "Datos enviados a servicios externos" is collapsed into a summary, and mobile layout, dropdown arrows, dialogs and notices are easier to use.
* Fixed: the API key help now names the "Probar conexión" button.

= 1.1.2 =
* Fixed: the edit modal no longer hides its fields on most screens.
* Fixed: editing only the meta description no longer replaces the short description or excerpt.
* Fixed: clearing a field or removing a tag in the edit modal is now saved.
* Fixed: content edited by hand is no longer marked as generated with AI.
* Fixed: editing the short description keeps its basic HTML.
* Fixed: the Dashboard, the Productos and Blog filters and the scan summary now use the same "Sin SEO" criterion.
* Fixed: saving without connection now shows an error.
* Improved: choosing fields before generating only requests those fields from the AI.
* Improved: card footer buttons wrap on small screens.
* Changed: requires PHP 8.2.

= 1.1.1 =
* Fixed the "días" unit in Configuración → Log de generaciones, which appeared below the field instead of next to it.
* Prompt and business profile text areas now use the full width of their card.
* "A qué se dedica" now shows its label above the field, like the rest of the business profile.

= 1.1.0 =
* Redesigned admin panel with the shared HUP design: one page with Dashboard, Productos, Blog and Configuración sections, consistent cards, forms and notifications. Old menu links keep working.
* Fixed misaligned fields in the business profile form.
* Removed the legacy admin stylesheet, so admin pages load less CSS.

= 1.0.1 =
* New business profile: site type (online store, services, fully digital business or blog), industry, audience, differentiators, delivery mode and geographic scope (local, regional, national or international). National sites now get keywords without city names; local ones get their city in titles and keywords.
* Rewritten default prompts, following current OpenAI and Gemini guidance. Prompts you never edited are upgraded automatically; customised ones are kept as they are.
* "Completar" now fills only empty fields by default and asks the AI only for those. A new "Sobrescribir" option restores replacing existing text.
* Generated descriptions and excerpts are saved through WordPress: posts keep a revision and WooCommerce refreshes its product data.
* The edit modal only saves the fields you changed, so embeds and other HTML in the content are no longer stripped.
* SEO fields can be edited in the modal without an SEO plugin, and the generated SEO title is now used as the page title.
* "Mejorar" applies only the selected options, previews the full proposed content, warns about images or embeds that would be lost, saves proper HTML and refuses posts too long to rewrite in full.
* Requests ask OpenAI and Gemini not to store them (store: false).
* Lowered the minimum PHP version to 8.0.
* Updated model catalogue: GPT-6 Luna, GPT-6.1 Terra, GPT-6.1 Sol and GPT-6 Astra for OpenAI; Gemini 3.5 Flash-Lite, Gemini 3.8 Flash and Gemini 4 Argon for Google. Models that the providers have retired or are retiring (GPT-4 Turbo, GPT-5, GPT-4o, Gemini 2.5 and Gemini 3.7 Flash) were removed; if you had one selected, the plugin switches to the provider's default.
* New defaults: GPT-6 Luna and Gemini 3.8 Flash. Gemini 2.5 Flash is no longer available to new Google accounts.
* Reasoning models now use a low reasoning effort and get enough output room, so responses are no longer cut short and the connection test works with GPT-5 and later.
* OpenAI now uses Structured Outputs, like Gemini already did, so every response follows the expected format.
* A response cut off by the token limit now shows an error instead of saving incomplete fields.
* Clearer errors when a model is overloaded or not included in your provider plan (for example, Gemini 4 on Google's free tier).
* Logged costs now include input tokens and, for Gemini, reasoning tokens. Announced price increases apply automatically on their date.
* Fixed accented characters and emoji being corrupted when a malformed response had to be recovered.
* Responses are no longer cached when caching is not requested.

= 1.0.0 =
* First public release.
* Fills in WooCommerce products and posts with AI: long description, short description or excerpt, tags, alt text, SEO title, meta description, focus keyword and Open Graph.
* OpenAI (GPT-5, GPT-5 Mini, GPT-5 Nano, GPT-4o, GPT-4o Mini, GPT-4 Turbo) and Google Gemini (3.7 Flash, 2.5 Flash, 2.5 Pro, 2.5 Flash Lite) providers.
* Creation of complete blog posts with AI, with configurable tone and length.
* Improvement of existing posts, with a preview before applying.
* Score from 0 to 100 with a breakdown: which fields are measured on your installation and how much each one contributes.
* Catalogue-wide score scanning that uses no AI.
* Manual edit modal for every field, including your SEO plugin's.
* Automatic detection of RankMath, Yoast SEO and All In One SEO, plus a native mode that outputs meta tags.
* Warning when a customised prompt asks for fields the installation does not fill in.
* Generation log with tokens and costs, with configurable automatic pruning.
* Cost calculator by model and volume.
* Customisable prompts with dynamic variables.
* API keys encrypted with AES-256-CBC.

== Upgrade Notice ==

= 1.3.0 =
The "Otros plugins HUP" section is now "Más de HUP" and compares the free plugin with the Pro add-on. Nothing changes in how SEO is generated.

= 1.2.2 =
The "Completar" button is now called "Generar SEO". It works the same. No settings change.

= 1.2.1 =
Replaces Gemini 4 Argon, which Google retired on December 15, 2026, and updates the model list. If you used a retired model, the plugin moves you to its replacement.

= 1.2.0 =
The panel moves to WooCommerce → HUP - SEO con IA (or Tools). Adds SEOPress, The SEO Framework and Slim SEO, and avoids repeated meta tags with Bricks. No settings change.

= 1.1.2 =
Fixes manual editing: the short description is no longer replaced, and cleared fields and tags are saved. Requires PHP 8.2.

= 1.1.1 =
Small layout fixes in Configuración. No settings change.

= 1.1.0 =
Admin panel redesign. No settings change.

= 1.0.1 =
Adds a business profile (local or national SEO, store, services, digital or blog). "Completar" now only fills empty fields; enable "Sobrescribir" in Configuración if you relied on it replacing text. Supports PHP 8.0+ and current OpenAI and Gemini models.

= 1.0.0 =
First public release. No update steps required.
