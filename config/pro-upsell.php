<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package abono-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Abono Pro',
    'url'        => 'https://plogins.com/abono-pro/pricing/',
    'sellable'   => true,
    'price_from' => 29,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'Welcome email, double opt-in, custom fields and Mailchimp, Brevo or Klaviyo sync ship in version 0.6.0. Feature-complete PRO.',
        'pl' => 'E-mail powitalny, double opt-in, własne pola i synchronizacja Mailchimp, Brevo lub Klaviyo są wdrożone w wydaniu 0.6.0. Feature-complete PRO.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Automatic welcome email', 'desc' => 'Send a welcome email automatically on each new subscriber.'],
            'pl' => ['title' => 'Automatyczny e-mail powitalny', 'desc' => 'Automatyczna wysyłka e-maila powitalnego do nowych subskrybentów.'],
        ],
        [
            'en' => ['title' => 'Double opt-in confirmation', 'desc' => 'Send a verification link; a new subscriber stays pending until they click it, and only then gets the welcome email, provider sync and a place in the CSV export.'],
            'pl' => ['title' => 'Weryfikacja double opt-in', 'desc' => 'Wysyła link potwierdzający. Do kliknięcia subskrybent ma status oczekującego: nie dostaje e-maila powitalnego, nie trafia do synchronizacji ani do eksportu CSV.'],
        ],
        [
            'en' => ['title' => 'Custom fields and tags', 'desc' => 'Capture extra checkout fields and tag subscribers by source.'],
            'pl' => ['title' => 'Własne pola i tagi', 'desc' => 'Zbieranie dodatkowych pól na stronie zamówienia i tagowanie subskrybentów według źródła.'],
        ],
        [
            'en' => ['title' => 'Mailchimp provider sync', 'desc' => 'Push consented subscribers to Mailchimp with default or per-source list routing.'],
            'pl' => ['title' => 'Synchronizacja Mailchimp', 'desc' => 'Przekazywanie subskrybentów ze zgodą do Mailchimp na domyślną listę odbiorców lub listę przypisaną do źródła zapisu.'],
        ],
        [
            'en' => ['title' => 'Brevo provider sync', 'desc' => 'Push consented subscribers to Brevo with custom fields mapped to contact attributes.'],
            'pl' => ['title' => 'Synchronizacja Brevo', 'desc' => 'Przekazywanie subskrybentów ze zgodą do Brevo z polami własnymi jako atrybutami kontaktu.'],
        ],
        [
            'en' => ['title' => 'Klaviyo provider sync', 'desc' => 'Push consented subscribers to Klaviyo with custom fields mapped to profile properties.'],
            'pl' => ['title' => 'Synchronizacja Klaviyo', 'desc' => 'Przekazywanie subskrybentów ze zgodą do Klaviyo z polami własnymi jako właściwościami profilu.'],
        ],
    ],
];
