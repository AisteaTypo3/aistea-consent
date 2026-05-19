<?php

declare(strict_types=1);

namespace Aistea\AisteaConsent\Registry;

use Aistea\AisteaConsent\Consent\PresetDefinition;

final class ConsentPresetRegistry
{
    /**
     * @return array<string, PresetDefinition>
     */
    public function getPresets(): array
    {
        return [
            'youtube' => new PresetDefinition(
                key: 'youtube',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.youtube.title',
                category: 'external_media',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.youtube.description',
                privacyUrl: 'https://policies.google.com/privacy',
                processingMode: 'iframe',
                consentScope: 'service',
                hosts: ['www.youtube.com', 'www.youtube-nocookie.com'],
                cookies: ['YSC', 'VISITOR_INFO1_LIVE']
            ),
            'vimeo' => new PresetDefinition(
                key: 'vimeo',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.vimeo.title',
                category: 'external_media',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.vimeo.description',
                privacyUrl: 'https://vimeo.com/privacy',
                processingMode: 'iframe',
                consentScope: 'service',
                hosts: ['player.vimeo.com']
            ),
            'google_maps' => new PresetDefinition(
                key: 'google_maps',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.google_maps.title',
                category: 'external_media',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.google_maps.description',
                privacyUrl: 'https://policies.google.com/privacy',
                processingMode: 'iframe',
                consentScope: 'service',
                hosts: ['www.google.com', 'maps.google.com']
            ),
            'matomo' => new PresetDefinition(
                key: 'matomo',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.matomo.title',
                category: 'analytics',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.matomo.description',
                privacyUrl: 'https://matomo.org/privacy-policy/',
                processingMode: 'script',
                consentScope: 'service',
                cookies: ['_pk_id', '_pk_ses']
            ),
            'ga4' => new PresetDefinition(
                key: 'ga4',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.ga4.title',
                category: 'analytics',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.ga4.description',
                privacyUrl: 'https://policies.google.com/privacy',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['www.googletagmanager.com', 'www.google-analytics.com'],
                cookies: ['_ga', '_ga_*'],
                editorRecommended: false
            ),
            'gtm' => new PresetDefinition(
                key: 'gtm',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.gtm.title',
                category: 'marketing',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.gtm.description',
                privacyUrl: 'https://policies.google.com/privacy',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['www.googletagmanager.com'],
                editorRecommended: false
            ),
            'recaptcha' => new PresetDefinition(
                key: 'recaptcha',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.recaptcha.title',
                category: 'functional',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.recaptcha.description',
                privacyUrl: 'https://policies.google.com/privacy',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['www.google.com', 'www.gstatic.com'],
                editorRecommended: false
            ),
            'friendly_captcha' => new PresetDefinition(
                key: 'friendly_captcha',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.friendly_captcha.title',
                category: 'functional',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.friendly_captcha.description',
                privacyUrl: 'https://friendlycaptcha.com/legal/privacy-end-users/',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['cdn.jsdelivr.net', 'global.frcapi.com']
            ),
            'spotify' => new PresetDefinition(
                key: 'spotify',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.spotify.title',
                category: 'external_media',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.spotify.description',
                privacyUrl: 'https://www.spotify.com/privacy',
                processingMode: 'iframe',
                consentScope: 'service',
                hosts: ['open.spotify.com']
            ),
            'soundcloud' => new PresetDefinition(
                key: 'soundcloud',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.soundcloud.title',
                category: 'external_media',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.soundcloud.description',
                privacyUrl: 'https://soundcloud.com/pages/privacy',
                processingMode: 'iframe',
                consentScope: 'service',
                hosts: ['w.soundcloud.com']
            ),
            'calendly' => new PresetDefinition(
                key: 'calendly',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.calendly.title',
                category: 'functional',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.calendly.description',
                privacyUrl: 'https://calendly.com/privacy',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['assets.calendly.com']
            ),
            'hubspot' => new PresetDefinition(
                key: 'hubspot',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.hubspot.title',
                category: 'marketing',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.hubspot.description',
                privacyUrl: 'https://legal.hubspot.com/privacy-policy',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['js.hs-scripts.com', 'forms.hsforms.com'],
                editorRecommended: false
            ),
            'hotjar' => new PresetDefinition(
                key: 'hotjar',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.hotjar.title',
                category: 'analytics',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.hotjar.description',
                privacyUrl: 'https://www.hotjar.com/legal/policies/privacy/',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['static.hotjar.com', 'script.hotjar.com'],
                cookies: ['_hjSessionUser_*', '_hjSession_*'],
                editorRecommended: false
            ),
            'meta_pixel' => new PresetDefinition(
                key: 'meta_pixel',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.meta_pixel.title',
                category: 'marketing',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.meta_pixel.description',
                privacyUrl: 'https://www.facebook.com/privacy/policy/',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['connect.facebook.net'],
                cookies: ['_fbp'],
                editorRecommended: false
            ),
            'linkedin_insight' => new PresetDefinition(
                key: 'linkedin_insight',
                title: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.linkedin_insight.title',
                category: 'marketing',
                description: 'LLL:EXT:aistea_consent/Resources/Private/Language/locallang_frontend.xlf:preset.linkedin_insight.description',
                privacyUrl: 'https://www.linkedin.com/legal/privacy-policy',
                processingMode: 'script',
                consentScope: 'service',
                hosts: ['snap.licdn.com'],
                editorRecommended: false
            ),
        ];
    }
}
