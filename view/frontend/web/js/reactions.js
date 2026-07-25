/**
 * SomePlus MageContentReactions JavaScript
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

define([
    'jquery',
    'mage/translate',
    'mage/cookies'
], function ($, $t) {
    'use strict';

    return function (config, element) {
        var $container = $(element);
        var $buttons = $container.find('.reaction-btn');
        var $message = $container.find('.reactions-message');
        var $messageText = $container.find('.message-text');
        var $totalCount = $container.find('.total-count');
        var isProcessing = false;
        var currentUserReaction = null;

        /**
         * Initialize the component
         */
        function init() {
            bindEvents();
            
            // Load data via AJAX to avoid FPC issues
            if (config.loadOnInit) {
                loadReactionData();
            } else {
                updateUI(config.counts || {}, config.userReaction || null);
            }
        }

        /**
         * Load reaction data via AJAX
         */
        function loadReactionData() {
            $.ajax({
                url: config.countsUrl,
                type: 'GET',
                dataType: 'json',
                data: {
                    entity_type: config.entityType,
                    entity_id: config.entityId
                },
                success: function (response) {
                    if (response.success) {
                        currentUserReaction = response.user_reaction;
                        updateUI(response.counts || {}, response.user_reaction);
                        updateTotalCount(response.total_count || 0);
                    }
                },
                error: function () {
                    console.error('Failed to load reaction data');
                }
            });
        }

        /**
         * Bind click events to reaction buttons
         */
        function bindEvents() {
            $buttons.on('click', function (e) {
                e.preventDefault();
                
                if (isProcessing) {
                    return;
                }

                var $btn = $(this);
                var reactionType = $btn.data('reaction-type');

                // Check if user can react
                if (!config.isLoggedIn && !config.guestAllowed) {
                    showMessage($t('Please log in to add reactions.'), 'info');
                    return;
                }

                toggleReaction(reactionType, $btn);
            });
        }

        /**
         * Toggle reaction via AJAX
         *
         * @param {string} reactionType
         * @param {jQuery} $btn
         */
        function toggleReaction(reactionType, $btn) {
            isProcessing = true;
            $btn.addClass('loading');
            hideMessage();

            $.ajax({
                url: config.toggleUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    entity_type: config.entityType,
                    entity_id: config.entityId,
                    reaction_type: reactionType,
                    form_key: $.mage.cookies.get('form_key')
                },
                success: function (response) {
                    if (response.success) {
                        currentUserReaction = response.user_reaction;
                        updateUI(response.counts || {}, response.user_reaction);
                        updateTotalCount(response.total_count || 0);
                        showMessage(response.message, 'success');
                    } else {
                        showMessage(response.message || $t('An error occurred.'), 'error');
                        
                        if (response.require_login) {
                            // Optionally redirect to login
                            // window.location.href = '/customer/account/login/';
                        }
                    }
                },
                error: function () {
                    showMessage($t('An error occurred. Please try again.'), 'error');
                },
                complete: function () {
                    isProcessing = false;
                    $btn.removeClass('loading');
                }
            });
        }

        /**
         * Update UI with new counts and user reaction
         *
         * @param {Object} counts
         * @param {string|null} userReaction
         */
        function updateUI(counts, userReaction) {
            $buttons.each(function () {
                var $btn = $(this);
                var type = $btn.data('reaction-type');
                var count = counts[type] ? parseInt(counts[type], 10) : 0;
                var $countSpan = $btn.find('.reaction-count');

                // Update count display
                if ($countSpan.length) {
                    $countSpan.attr('data-count', count);
                    $countSpan.text(count > 0 ? count : '');
                }

                // Update active state
                if (userReaction === type) {
                    $btn.addClass('active');
                } else {
                    $btn.removeClass('active');
                }
            });
        }

        /**
         * Update total count display
         *
         * @param {number} total
         */
        function updateTotalCount(total) {
            total = parseInt(total, 10) || 0;
            $totalCount.attr('data-total', total);
            if (total > 0) {
                $totalCount.text($t('%1 reactions').replace('%1', total));
            } else {
                $totalCount.text('');
            }
        }

        /**
         * Show message
         *
         * @param {string} text
         * @param {string} type
         */
        function showMessage(text, type) {
            $messageText.text(text);
            $message
                .removeClass('success error info')
                .addClass(type)
                .fadeIn(200);

            // Auto-hide after 3 seconds
            setTimeout(function () {
                hideMessage();
            }, 3000);
        }

        /**
         * Hide message
         */
        function hideMessage() {
            $message.fadeOut(200);
        }

        /**
         * Refresh counts from server
         */
        function refreshCounts() {
            loadReactionData();
        }

        // Initialize
        init();

        // Expose refresh method for external use
        $container.data('reactions', {
            refresh: refreshCounts
        });
    };
});
