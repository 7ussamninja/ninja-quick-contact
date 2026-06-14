/**
 * Ninja Quick Contact - Frontend Script
 * Author: Ninja (7ussam)
 * Author URI: https://github.com/7ussamninja
 */

(function($) {
    'use strict';

    class NinjaQuickContact {
        constructor() {
            this.widget = $('#nqc-floating-widget');
            this.mainButton = $('.nqc-main-button');
            this.optionsContainer = $('.nqc-contact-options');
            this.overlay = $('.nqc-overlay');
            this.optionButtons = $('.nqc-option-button');
            this.isOpen = false;
            this.settings = ninjaQcData.settings || {};
            this.buttons = ninjaQcData.buttons || [];

            this.init();
        }

        init() {
            this.bindEvents();
            this.initAccessibility();
            console.log('✅ Ninja Quick Contact initialized successfully!');
        }

        bindEvents() {
            // Main button click
            this.mainButton.on('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                this.toggleMenu();
            });

            // Overlay click
            this.overlay.on('click', () => {
                this.closeMenu();
            });

            // Option buttons click
            this.optionButtons.on('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const button = $(e.currentTarget);
                this.handleButtonClick(button);
            });

            // Close on ESC key
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) {
                    this.closeMenu();
                }
            });

            // Close when clicking outside
            $(document).on('click', (e) => {
                if (this.isOpen && !this.widget.has(e.target).length) {
                    this.closeMenu();
                }
            });

            // Prevent clicks inside widget from closing
            this.widget.on('click', (e) => {
                e.stopPropagation();
            });
        }

        initAccessibility() {
            // Keyboard navigation
            this.mainButton.on('keypress', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.toggleMenu();
                }
            });

            this.optionButtons.on('keypress', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    $(e.currentTarget).trigger('click');
                }
            });
        }

        toggleMenu() {
            if (this.isOpen) {
                this.closeMenu();
            } else {
                this.openMenu();
            }
        }

        openMenu() {
            this.isOpen = true;
            this.mainButton.addClass('nqc-active');
            this.optionsContainer.addClass('nqc-active');
            this.overlay.addClass('nqc-active');

            // Set ARIA attributes
            this.mainButton.attr('aria-expanded', 'true');

            // Focus first option button
            setTimeout(() => {
                this.optionButtons.first().focus();
            }, 300);
        }

        closeMenu() {
            this.isOpen = false;
            this.mainButton.removeClass('nqc-active');
            this.optionsContainer.removeClass('nqc-active');
            this.overlay.removeClass('nqc-active');

            // Set ARIA attributes
            this.mainButton.attr('aria-expanded', 'false');

            // Return focus to main button
            this.mainButton.focus();
        }

        handleButtonClick(button) {
            const type = button.data('type');
            const value = button.data('value');
            const label = button.data('label') || type;
            const message = button.data('message') || '';

            console.log('Button clicked:', {type, value, label, message});

            // Check if value is empty
            if (!value || value === '') {
                console.warn('⚠️ No value set for button:', type);

                // Better error message based on language
                const errorMessages = {
                    'ar': {
                        'phone': 'الرجاء إضافة رقم الهاتف في الإعدادات أولاً',
                        'whatsapp': 'الرجاء إضافة رقم الواتساب في الإعدادات أولاً',
                        'email': 'الرجاء إضافة البريد الإلكتروني في الإعدادات أولاً',
                        'default': 'الرجاء إضافة قيمة لهذا الزر في الإعدادات أولاً'
                    },
                    'en': {
                        'phone': 'Please add phone number in settings first',
                        'whatsapp': 'Please add WhatsApp number in settings first',
                        'email': 'Please add email address in settings first',
                        'default': 'Please configure this button in settings first'
                    }
                };

                const lang = ninjaQcData.language || 'en';
                const msg = errorMessages[lang][type] || errorMessages[lang]['default'];
                alert(msg);
                return;
            }

            // Track analytics
            if (ninjaQcData.analyticsEnabled) {
                this.trackClick(type, label);
            }

            // Fire pixel events
            if (ninjaQcData.pixelEventsEnabled) {
                this.firePixelEvents(type);
            }

            // Handle action
            const url = this.getButtonUrl(type, value, message);
            console.log('Opening URL:', url);

            if (url) {
                if (type === 'phone') {
                    window.location.href = url;
                    // Close immediately for phone (page will change)
                    this.closeMenu();
                } else {
                    // Open in new tab
                    const newWindow = window.open(url, '_blank', 'noopener,noreferrer');

                    // Close menu after opening
                    setTimeout(() => {
                        this.closeMenu();
                    }, 500);
                }
            } else {
                console.error('Failed to generate URL for:', type);
            }
        }

        getButtonUrl(type, value, message) {
            if (!value) return null;

            switch (type) {
                case 'phone':
                    return `tel:${value}`;

                case 'whatsapp':
                    const whatsappMsg = encodeURIComponent(message || 'Hello!');
                    return `https://wa.me/${value}?text=${whatsappMsg}`;

                case 'email':
                    const subject = encodeURIComponent('Contact from website');
                    const body = encodeURIComponent(message || 'Hello,\n\nI would like to get in touch.\n\nThank you');
                    return `mailto:${value}?subject=${subject}&body=${body}`;

                case 'telegram':
                    return `https://t.me/${value}`;

                case 'facebook':
                    return value.startsWith('http') ? value : `https://facebook.com/${value}`;

                case 'instagram':
                    return value.startsWith('http') ? value : `https://instagram.com/${value}`;

                case 'twitter':
                    return value.startsWith('http') ? value : `https://twitter.com/${value}`;

                case 'location':
                    return value.startsWith('http') ? value : `https://maps.google.com/?q=${encodeURIComponent(value)}`;

                default:
                    return value;
            }
        }

        trackClick(buttonType, buttonLabel) {
            $.ajax({
                url: ninjaQcData.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'ninja_qc_track_click',
                    nonce: ninjaQcData.nonce,
                    button_type: buttonType,
                    button_label: buttonLabel,
                    page_url: window.location.href,
                    referrer: document.referrer
                },
                success: function(response) {
                    if (response.success) {
                        console.log('✅ Click tracked:', buttonType);
                    }
                },
                error: function() {
                    console.log('❌ Failed to track click');
                }
            });
        }

        firePixelEvents(buttonType) {
            const pixelEvents = ninjaQcData.pixelEvents || [];

            pixelEvents.forEach(event => {
                // Check if event applies to this button
                if (event.button_type !== 'all' && event.button_type !== buttonType) {
                    return;
                }

                try {
                    switch (event.platform) {
                        case 'facebook':
                            if (typeof fbq !== 'undefined') {
                                fbq('track', event.event_name, {
                                    content_name: buttonType,
                                    content_category: 'contact'
                                });
                                console.log('✅ Facebook Pixel fired:', event.event_name);
                            }
                            break;

                        case 'google':
                            if (typeof gtag !== 'undefined') {
                                gtag('event', event.event_name, {
                                    event_category: 'contact',
                                    event_label: buttonType
                                });
                                console.log('✅ Google Analytics fired:', event.event_name);
                            }
                            break;

                        case 'tiktok':
                            if (typeof ttq !== 'undefined') {
                                ttq.track(event.event_name);
                                console.log('✅ TikTok Pixel fired:', event.event_name);
                            }
                            break;

                        case 'snapchat':
                            if (typeof snaptr !== 'undefined') {
                                snaptr('track', event.event_name);
                                console.log('✅ Snapchat Pixel fired:', event.event_name);
                            }
                            break;

                        case 'custom':
                            if (event.custom_code) {
                                eval(event.custom_code);
                                console.log('✅ Custom code executed');
                            }
                            break;
                    }
                } catch (error) {
                    console.error('❌ Pixel event error:', error);
                }
            });
        }
    }

    // Initialize on document ready
    $(document).ready(function() {
        if ($('#nqc-floating-widget').length) {
            new NinjaQuickContact();
        }
    });

})(jQuery);
