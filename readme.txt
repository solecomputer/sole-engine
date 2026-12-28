=== Sole Engine - AI LLM Provider ===
Contributors: solecomputer
Tags: ai, artificial intelligence, llm, embeddings, ai provider
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.2
License: AGPL-3.0-only
License URI: https://www.gnu.org/licenses/agpl-3.0.html

A site-wide AI engine for WordPress: one key, one place to configure, and a local API that powers AI features across your plugins.

== Description ==

Sole Engine gives a WordPress site a single AI connection. You enter one key in
one settings page, and the plugins that call Sole Engine share it. On
WordPress 7, a plugin can also select Sole Engine as its AI Client provider.

* One key, entered once
* Semantic indexing of your content
* A local PHP API other plugins call
* If the service is unreachable, your site keeps working. The plugin is built
  so that its own failure does not break the site.

= External services =

This plugin relies on Sole Engine, an external service operated by Sole
Computer (https://sole.computer). The plugin cannot perform AI work without
it, and it requires an Engine key, which you create in your Sole Account at
https://account.sole.computer/.

Terms of service: https://sole.computer/wordpress/engine/terms.html
Privacy policy: https://sole.computer/wordpress/engine/privacy.html

The plugin contacts `engine.sole.computer` over HTTPS. The link to
https://account.sole.computer/ is for a person to create or revoke keys; the
plugin does not send that site your key or content. In debug mode an
administrator can replace the Engine destination with another HTTPS host.

**What is sent, and when.** Every Engine request includes a site identifier;
authenticated requests also include the saved key. Consumer plugins can send
task names, content and options for asynchronous AI work. On WordPress 7, the
Sole provider can send prompt content synchronously to `/v1/tasks/execute` from
any request context, including a front-end page, while the default-on "Allow on
front-end requests" setting remains enabled. That call can consume account
quota. Disabling that setting confines it to admin, REST, cron and AJAX.

Loading Settings > Sole Engine with a usable configuration can check the saved
key and account quota at `/v1/account/status`; Refresh Account Status forces
another check.

With semantic features enabled, saving or publishing a public post sends its
title, content and excerpt for embedding. The background indexing job also
sends visible WooCommerce product attribute names and values for embedding.
Password-protected posts are not
selected for indexing. Deleting or unpublishing sends
field-scoped selectors that remove those embeddings. WordPress cron also does
background work: `sole_engine_bulk_index_batch` can run every minute while an
indexing drain is owed, and `sole_engine_reindex_poll` can run a daily check.
The daily check sends the ID of every published post without a password, and for
indexed posts the field names, chunk numbers and content versions but no text, so
that the service can remove entries for posts the site no longer has and say
which entries are missing. The daily check itself uses quota, and missing and
failed entries are sent again, which uses more. The check also reads the public, unauthenticated, non-billable
embedding-space identity; a large site continues it in further cron runs. These
jobs are scheduled only on a configured site. Ordinary site traffic can schedule
them without an administrator opening the settings page. If the service's
embedding model or version changes, the plugin can automatically re-embed the
full corpus, which consumes quota.

**Stored data.** Synchronous task content is processed transiently. Asynchronous
task records can retain their submitted content and reply while pending and for
a limited period after completion. Semantic indexing transmits raw chunks to
derive embeddings; the service stores vectors and coordinate/version metadata,
not the raw indexed text. The settings page can ask the Engine to delete the
indexed content and task history held under your account for the site address
shown there.
Turning semantic features off stops embedding, deletion and semantic cron
requests, but does not disable non-semantic LLM operations or account checks.

== Installation ==

1. Install and activate Sole Engine.
2. Open https://account.sole.computer/ and create a key.
3. Paste it into Settings > Sole Engine and save.

== Frequently Asked Questions ==

= Do I need a key? =

Yes. Without one the plugin installs and activates normally but performs no AI
work.

= Can I stop content being stored? =

Turning semantic features off stops new indexing from starting. A purge from the
settings page asks the Engine to delete the indexed content and task history held
under your account for the site address and Engine address shown there.

== Licence ==

See `LICENSE` and `SOLE-ADDITIONAL-TERMS.txt` for the SOLE Section-7 notice.
Copyright (C) 2026 Sole Computer.

== Source code ==

The distributed PHP and `admin.js` files are the complete, human-readable
plugin source. No bundler or minifier is used. Release packages are generated
by a deterministic allowlisted packaging step that normalizes line endings and
removes non-distributed comments.

== Changelog ==

= 1.0.2 =
* A daily check removes index entries for posts you no longer have and sends again what is missing. It uses quota.
* WooCommerce product attributes are indexed for search.
* Other plugins can read how far the first indexing has got.
* A post that keeps failing to index is no longer resent without limit.
* Password-protected posts are not selected for indexing.
* A save that moves text between title, content and excerpt is now detected.
* The indexing buttons say what ran, what failed, or why nothing ran.
* The purge text names the Engine and the site address it covers.
* An account check updates the whole settings page, with no extra reload.
* The console's post_types field filters the results shown.
* Diagnostics tables fit narrow screens.
* Reliability fixes for semantic indexing.

= 1.0.1 =
* Reliability fixes for semantic indexing: recover missing cron schedules, reconcile failed indexing receipts for retry, and scope deletions to each indexed field.

= 1.0.0 =
* Initial release.
