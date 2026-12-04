<?php

declare(strict_types=1);

namespace Subscribe\Admin;

defined('ABSPATH') || exit;

use Subscribe\Contract\HasHooks;

/**
 * Admin settings page registered as a WooCommerce submenu.
 *
 * Stores everything in the `subscribe_settings` option (array): the master
 * toggle, the consent checkbox label and its default checked state. All output
 * is escaped; all input is sanitised on save.
 */
final class Settings implements HasHooks
{
    public const OPTION = 'subscribe_settings';

    private const PAGE  = 'subscribe-settings';
    private const GROUP = 'subscribe_settings_group';

    private ?ProUpsell $proUpsell = null;

    private function proUpsell(): ProUpsell
    {
        return $this->proUpsell ??= new ProUpsell();
    }

    public function registerHooks(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_filter('plugin_action_links_' . plugin_basename(\Subscribe\PLUGIN_FILE), [$this, 'actionLinks']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_init', [$this, 'addPrivacyPolicyContent']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        $this->proUpsell()->registerHooks();
    }

    public function enqueueAssets(string $hook): void
    {
        if ('woocommerce_page_' . self::PAGE !== $hook) {
            return;
        }

        wp_enqueue_style(
            'subscribe-admin',
            SUBSCRIBE_URL . 'assets/css/admin.css',
            [],
            \Subscribe\VERSION,
        );

        wp_enqueue_script(
            'subscribe-admin',
            SUBSCRIBE_URL . 'assets/js/admin.js',
            [],
            \Subscribe\VERSION,
            true,
        );
    }

    public function addMenuPage(): void
    {
        add_submenu_page(
            'woocommerce',
            __('Abono: newsletter opt-in', 'abono'),
            __('Subscribe', 'abono'),
            'manage_woocommerce',
            self::PAGE,
            [$this, 'renderPage'],
        );
    }

    /**
     * Shortcuts to the plugin's screens on the Plugins list.
     *
     * @param array<int|string, string> $links
     * @return array<int|string, string>
     */
    public function actionLinks(array $links): array
    {
        array_unshift(
            $links,
            sprintf('<a href="%s">%s</a>', esc_url(admin_url('admin.php?page=' . self::PAGE)), esc_html__('Settings', 'abono')),
            sprintf('<a href="%s">%s</a>', esc_url(admin_url('edit.php?post_type=' . \Subscribe\PostType\Subscriber::POST_TYPE)), esc_html__('Subscribers', 'abono')),
        );

        return $links;
    }

    public function registerSettings(): void
    {
        register_setting(
            self::GROUP,
            self::OPTION,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize'],
            ],
        );

        add_filter(
            'option_page_capability_' . self::GROUP,
            static fn (): string => 'manage_woocommerce',
        );
    }

    public function renderPage(): void
    {
        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        $settings = $this->settings();
        ?>
        <div class="wrap subscribe-admin">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

            <?php $this->proUpsell()->banner(); ?>

            <div class="subscribe-intro">
                <h2><?php esc_html_e('Grow your newsletter from checkout', 'abono'); ?></h2>
                <p>
                    <?php esc_html_e('Add a GDPR-minded newsletter opt-in to your checkout (unchecked by default) and collect subscribers with explicit consent. Every opt-in is stored privately with its source and timestamp, ready to review and export.', 'abono'); ?>
                </p>
            </div>

            <?php
            $default_label = __('Yes, sign me up for the newsletter.', 'abono');
            $label_value   = (string) ($settings['label'] ?? '');
            $preview_label = '' !== $label_value ? $label_value : $default_label;
            ?>

            <form method="post" action="options.php">
                <?php settings_fields(self::GROUP); ?>

                <div class="subscribe-card">
                    <h2>
                        <span class="subscribe-card__accent" aria-hidden="true"></span>
                        <?php esc_html_e('Where it appears', 'abono'); ?>
                        <span class="subscribe-card__hint">
                            <?php esc_html_e('Turn the opt-in on and choose where customers see it.', 'abono'); ?>
                        </span>
                    </h2>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Enable opt-in', 'abono'); ?>
                                </th>
                                <td>
                                    <label for="subscribe_enabled">
                                        <input type="checkbox" id="subscribe_enabled"
                                            name="<?php echo esc_attr(self::OPTION); ?>[enabled]" value="1"
                                            <?php checked((bool) ($settings['enabled'] ?? false), true); ?> />
                                        <?php esc_html_e('Show the newsletter opt-in to customers.', 'abono'); ?>
                                    </label>
                                    <p class="description">
                                        <?php esc_html_e('The master switch. When off, nothing renders anywhere and no new subscribers are collected, existing records stay intact.', 'abono'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="subscribe_checkout"><?php esc_html_e('Checkout checkbox', 'abono'); ?></label>
                                </th>
                                <td>
                                    <label for="subscribe_checkout">
                                        <input type="checkbox" id="subscribe_checkout"
                                            name="<?php echo esc_attr(self::OPTION); ?>[checkout]" value="1"
                                            <?php checked((bool) ($settings['checkout'] ?? true), true); ?> />
                                        <?php esc_html_e('Add the opt-in checkbox at checkout.', 'abono'); ?>
                                    </label>
                                    <p class="description">
                                        <?php esc_html_e('Places the checkbox in the order form so customers can subscribe as they buy, the highest-intent moment. The source is recorded as “checkout”. Turn off to keep the opt-in for other placements only.', 'abono'); ?>
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="subscribe-card">
                    <h2>
                        <span class="subscribe-card__accent" aria-hidden="true"></span>
                        <?php esc_html_e('Consent &amp; wording', 'abono'); ?>
                        <span class="subscribe-card__hint">
                            <?php esc_html_e('Word the consent and decide whether the box starts ticked.', 'abono'); ?>
                        </span>
                    </h2>
                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <label for="subscribe_label"><?php esc_html_e('Checkbox label', 'abono'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="subscribe_label" class="large-text"
                                        name="<?php echo esc_attr(self::OPTION); ?>[label]"
                                        value="<?php echo esc_attr($label_value); ?>"
                                        placeholder="<?php echo esc_attr($default_label); ?>" />
                                    <p class="description">
                                        <?php esc_html_e('The consent text shown next to the checkbox. State plainly what the customer agrees to receive, vague wording weakens GDPR consent. Leave blank to use the default below.', 'abono'); ?>
                                    </p>

                                    <div class="subscribe-preview" id="subscribe-preview" data-fallback="<?php echo esc_attr($default_label); ?>" aria-hidden="true">
                                        <span class="subscribe-preview__box"></span>
                                        <span class="subscribe-preview__text" id="subscribe-preview-text"><?php echo esc_html($preview_label); ?></span>
                                    </div>
                                    <p class="description subscribe-preview__caption">
                                        <?php esc_html_e('Live preview, how the opt-in row looks at checkout.', 'abono'); ?>
                                    </p>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <?php esc_html_e('Default state', 'abono'); ?>
                                </th>
                                <td>
                                    <label for="subscribe_default">
                                        <input type="checkbox" id="subscribe_default"
                                            name="<?php echo esc_attr(self::OPTION); ?>[default_checked]" value="1"
                                            <?php checked((bool) ($settings['default_checked'] ?? false), true); ?> />
                                        <?php esc_html_e('Start with the box ticked.', 'abono'); ?>
                                    </label>
                                    <p class="description">
                                        <?php esc_html_e('Leave off (recommended): the customer opts in deliberately, which is what GDPR requires. Ticking it pre-selects consent and may make it invalid in the EU/UK.', 'abono'); ?>
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php submit_button(); ?>
            </form>


            <?php $this->proUpsell()->cards(); ?>
        </div>
        <?php
    }

    /**
     * Sanitise the submitted settings before save.
     *
     * @param mixed $raw
     * @return array<string, mixed>
     */
    public function sanitize(mixed $raw): array
    {
        if (! is_array($raw)) {
            $raw = [];
        }

        return [
            'enabled'         => ! empty($raw['enabled']),
            'checkout'        => ! empty($raw['checkout']),
            'label'           => isset($raw['label']) ? sanitize_text_field((string) $raw['label']) : '',
            'default_checked' => ! empty($raw['default_checked']),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function settings(): array
    {
        $stored = get_option(self::OPTION, []);

        if (! is_array($stored)) {
            $stored = [];
        }

        /** @var array<string, mixed> $defaults */
        $defaults = require SUBSCRIBE_DIR . 'config/defaults.php';

        return array_merge($defaults, $stored);
    }

    /**
     * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
     */
    public function addPrivacyPolicyContent(): void
    {
        if (! function_exists('wp_add_privacy_policy_content')) {
            return;
        }

        wp_add_privacy_policy_content(
            'Abono - Newsletter Signup for WooCommerce',
            wp_kses_post(wpautop(sprintf(
                /* translators: %s: link to the privacy notice */
                __('What this plugin stores and sends is described at %s.', 'abono'),
                '<a href="https://plogins.com/abono/privacy/">plogins.com/abono/privacy/</a>',
            ))),
        );
    }
}
