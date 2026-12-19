=== Abono - Newsletter Signup for WooCommerce ===
Contributors: motylanogha
Tags: woocommerce, newsletter, opt-in, gdpr, checkout
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.1.15
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a newsletter opt-in checkbox to the WooCommerce checkout and records each subscriber's email, consent and signup date.

== Description ==

Abono puts a newsletter opt-in checkbox on your WooCommerce checkout. When a
customer ticks it and places the order, their email is saved on your own site
along with the consent flag, where the opt-in came from, and the date. You review
the list under WooCommerce and export it whenever you need it.

The checkbox is unticked by default, which is what most GDPR setups need: the
customer has to make an active choice to opt in. You can edit the label text, and
nothing is ever sent to an outside service, so the email addresses stay in your
database and nowhere else.

The plugin is built for the source to be easy to read and fork. If you hit a bug
or want to suggest a change, the code and issue tracker live at
[github.com/wppoland/abono](https://github.com/wppoland/abono).

= Documentation and links =

* **Documentation**: [plogins.com/abono/docs/](https://plogins.com/abono/docs/)
* **Plugin page**: [plogins.com/abono/](https://plogins.com/abono/)
* **Source code**: [github.com/wppoland/abono](https://github.com/wppoland/abono)
* **Bug reports and feature requests**: [github.com/wppoland/abono/issues](https://github.com/wppoland/abono/issues)


= What it does =

* Adds a newsletter opt-in checkbox to the classic WooCommerce checkout.
* Records the opt-in only when the customer ticks the box; it is unticked by default and the label is editable.
* Saves each subscriber as a private custom post type record with email, consent, source and signup date.
* Lists subscribers under WooCommerce > Subscribers in wp-admin.
* Exports the whole list to a CSV file with one click (CSV-injection safe).
* Skips duplicates, so the same email is never recorded twice.
* Keeps everything in your own database. No third-party email service is involved.
* Ships a translation template (.pot) and removes its data on uninstall.
* Declares HPOS compatibility and works with WooCommerce 8.0 and up.

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Abono Pro ==

Abono Pro is a separate paid plugin that extends Abono.

Included in Abono:

* Checkout checkbox
* CSV-injection-safe export
* Explicit GDPR consent
* Private subscriber records
* CSV export

Abono Pro adds:

* Automatic welcome email
* Double opt-in confirmation
* Custom fields and tags
* Mailchimp provider sync
* Brevo provider sync
* Klaviyo provider sync

The free edition is not a trial and its features stay available without a time limit.

* **Abono Pro** - [plogins.com/abono-pro/](https://plogins.com/abono-pro/)
* **Compare editions and pricing** - [plogins.com/abono-pro/pricing/](https://plogins.com/abono-pro/pricing/)
* **PRO documentation** - [plogins.com/abono-pro/docs/](https://plogins.com/abono-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/abono`, or install it from Plugins > Add New.
2. Activate it. WooCommerce must be installed and active first.
3. Open WooCommerce > Subscribe to turn the opt-in on, set the checkbox label, and choose whether it starts ticked.
4. Find the people who opted in under WooCommerce > Subscribers, and use the Export to CSV button there to download them.

== Frequently Asked Questions ==

= Does it need WooCommerce? =

Yes. WooCommerce has to be installed and active, otherwise the plugin shows a notice and does nothing.

= Is the checkbox ticked by default? =

No. It starts unticked so the customer opts in on purpose, which is what GDPR consent generally requires. There is a setting to pre-tick it if your local rules permit, but that is off out of the box.

= Where do the subscribers end up? =

In your WordPress database, as private "Subscriber" records under the WooCommerce menu. Each one holds the email, the consent flag, the source and the signup date. You can export the lot to CSV.

= Does it push subscribers to Mailchimp or anything like that? =

No. There is no integration with any external email platform. The addresses stay on your site and go where you decide to take them.

= Does the checkbox show on the block-based checkout? =

The opt-in renders on the classic (shortcode) checkout. The plugin declares compatibility with the cart and checkout blocks so it does not trigger a warning, but the checkbox itself currently appears on the classic checkout.


= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. Newsletter opt-in checkbox at checkout.
2. Settings under WooCommerce > Subscribe: placement, consent wording and default state.
3. The opt-in on a phone.

== External Services ==

Abono connects to no external services. The opt-in checkbox, the consent records and the CSV export all run on your own site, and no email addresses or order data are sent anywhere off it. Each subscriber is stored in your WordPress database as a private "subscribe_subscriber" custom post type record holding the email, consent flag, source and signup timestamp; its settings live in the "subscribe_settings" option. The plugin does not send email and is not tied to Mailchimp or any other mailing platform, so what you do with the exported list is entirely up to you.

== Translations ==

Abono is fully translatable and ships the `abono.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Privacy ==

Abono stores the email address, consent flag, source and consent time of each shopper who ticks the newsletter box at checkout as a private subscribe_subscriber post in your WordPress database, offers a CSV export to admins, registers a privacy data exporter and eraser, and sends no data off-site. Deleting the plugin removes its options and every stored subscriber.

Full details: [plogins.com/abono/privacy/](https://plogins.com/abono/privacy/)

== Changelog ==

= 1.1.15 =
* Fixed: deleting the plugin now also deletes the stored subscribers (email, consent and source). They used to stay in the database.

= 1.1.14 =
* Removed an unused field from the PRO notice config that still carried old release wording.

= 1.1.13 =
* PRO notice on the settings screen: plainer wording and plain quotes in the feature cards.

= 1.1.12 =
* The PRO notice on the settings screen describes each PRO feature the way the PRO plugin ships it.

= 1.1.11 =
* Changed: an opt-in for an email that is already stored fires the new `subscribe/subscriber_exists` action instead of being dropped silently. Abono Pro 1.0.22 uses it to send a fresh confirmation link to someone who never confirmed.
* Fix: the Subscribers screen no longer says the CSV export holds every subscriber. It holds those who opted in.

= 1.1.10 =
* Changed: the CSV export lists only people who opted in. A subscriber still waiting to confirm a double opt-in email (Abono Pro) is left out until they confirm.

= 1.1.9 =
* Plugins list shows shortcuts to the settings screens.

= 1.1.8 =
* Fixed: a personal data erasure request (Tools, Erase Personal Data) skipped subscribers in the Trash, so their email address stayed in the database until the Trash was emptied. Trashed subscribers are now erased and exported too.

= 1.1.7 =
* Fixed: the newsletter checkbox at checkout sits beside its text again on themes such as Storefront, where WooCommerce styles stacked it above the label.

= 1.1.6 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one.

= 1.1.5 =
* Links point at the new plogins.com address and the renamed GitHub repository.

= 1.1.4 =
* Security (low): the Subscribers screens now need the Manage WooCommerce permission, the same one the Export already asked for. Before, any Editor could open the Subscribers list under the WooCommerce menu and read every subscriber's email address.

= 1.1.3 =
* The upgrade notice's "Coming soon" and "Get notified" labels are English source strings for every language; Polish sites used to get their own Polish source text, which translators in other languages then saw untranslated.

= 1.1.2 =
* The checkout opt-in now carries its own security token, and the box is only read when that token checks out. An expired checkout page asks the shopper to reload instead of recording the opt-in.
* The live preview on the settings screen loads as an enqueued script instead of an inline one.

= 1.1.1 =
* The sidebar upgrade promo now follows the same dismissal as the banner. Dismissing the banner used to leave a full-height advert on the settings screen for good, which is not what the WordPress.org guideline on upgrade prompts means by used with moderation.

= 1.1.0 =
* Renamed to Abono. The WordPress.org review team asks a plugin name to lead with a distinctive, coined identifier rather than a generic descriptive word. Abono is Esperanto for a subscription. The text domain follows the name; the stored subscribers, the consent records, the settings and every hook are unchanged.

= 1.0.12 =
* Fixed: the CSV export built the whole file in memory before sending a byte of it. The subscriber list was read into one array, turned into a second array of finished lines and then joined into a single string, so a shop with 20,000 subscribers held 13.6 MB of PHP memory for a 1.35 MB file, and a longer list met the memory limit as a blank page with no download. Rows are now written out as they are read, which holds 842 KB for the same list, most of that the ID list the export reads in one go on purpose. The file is byte for byte the one the old code produced.
* Fixed: the export read each subscriber's consent record one at a time, one database query per subscriber. It now loads them 200 at a time and drops each batch again afterwards, so the same 20,000 subscribers took 100 reads instead of 20,000 and the object cache no longer grows by an entry per subscriber for the length of the download.

= 1.0.11 =
* Fixed: the PRO upgrade promo kept selling to people who had already bought the paid edition. Only the banner could be dismissed, so the sidebar promo and the locked feature cards followed a paying customer around for good. The promo now checks whether the paid edition is active and steps aside when it is.
* Fixed: a custom subscriber field whose key contained a hyphen was silently discarded. The field appeared at checkout and could even be required, so the customer had to fill it in, and the value was then thrown away with no error: the subscriber record and the CSV export were empty for that column forever. Keys with only letters, digits and underscores were unaffected, which made the loss look random.

= 1.0.10 =
* Fixed: deleting the plugin left the per-user "dismiss" flag from the PRO notice in the database. Uninstall now removes it for every user, not just the one who dismissed it.

= 1.0.9 =
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.0.8 =
* Renamed to Plogins Subscribe - Newsletter Signup for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.0.7 =
* Tested against WordPress 7.1. Verified by activating this build on a clean 7.1 install with WooCommerce 11.1, not by editing the header.

= 1.0.6 =
* Fixed the PRO promo on the settings screen quoting a price in PLN. PRO is priced and charged in EUR, so an admin on a Polish site was shown a zloty amount and then billed in euro, and the zloty figure was a fixed conversion that drifted from the real charge as the rate moved. The promo now shows the euro price that is actually taken.

= 1.0.4 =
* Translations: completed Polish, German and Spanish for the PRO upgrade panel.

= 1.0.3 =
* Accessibility improvements to the admin and storefront markup.
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.3 =
* Renamed to Plogins Subscribe for WooCommerce for a more distinctive plugin name.

= 0.1.2 =
* Adds `subscribe/checkout_after_optin` action for extra checkout fields (e.g. Subscribe Pro custom fields).
* Adds `subscribe/subscriber_meta` filter for extra subscriber post meta on create.
* Adds `subscribe/export_headers` and `subscribe/export_row` filters for CSV export extensions.

= 0.1.1 =
* Adds `subscribe/subscriber_consent_default` and `subscribe/confirm_url` hooks for premium double opt-in flows.
* Passes the confirmation URL to `subscribe/subscriber_created`.

= 0.1.0 =
* First release: checkout opt-in checkbox, private subscriber records storing consent, source and date, and CSV export.

== Upgrade Notice ==

= 1.1.4 =
Security release. Users with the Editor role could open the subscriber list and read subscribers' email addresses by direct link. Only shop managers and administrators can now. Update, nothing else to do.
