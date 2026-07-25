<?php
/**
 * SomePlus MageContentReactions Configuration Helper
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

/**
 * Class Config
 *
 * Helper for retrieving module configuration values
 */
class Config extends AbstractHelper
{
    private const XML_PATH_ENABLED = 'someplus_contentreactions/general/enabled';
    private const XML_PATH_ALLOW_GUEST = 'someplus_contentreactions/general/allow_guest';
    private const XML_PATH_REACTION_TYPES = 'someplus_contentreactions/general/reaction_types';
    private const XML_PATH_SHOW_ON_CMS = 'someplus_contentreactions/display/show_on_cms_pages';
    private const XML_PATH_EXCLUDED_PAGES = 'someplus_contentreactions/display/excluded_pages';
    private const XML_PATH_POSITION = 'someplus_contentreactions/display/position';
    private const XML_PATH_SHOW_COUNTS = 'someplus_contentreactions/display/show_counts';

    /**
     * Reaction type emoji mapping
     */
    private const REACTION_EMOJIS = [
        'like' => '👍',
        'love' => '❤️',
        'haha' => '😂',
        'wow' => '😮',
        'sad' => '😢',
        'celebrate' => '🎉',
    ];

    /**
     * Reaction type labels
     */
    private const REACTION_LABELS = [
        'like' => 'Like',
        'love' => 'Love',
        'haha' => 'Haha',
        'wow' => 'Wow',
        'sad' => 'Sad',
        'celebrate' => 'Celebrate',
    ];

    /**
     * Check if module is enabled
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Check if guest reactions are allowed
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isGuestAllowed(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ALLOW_GUEST,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get enabled reaction types
     *
     * @param int|null $storeId
     * @return array
     */
    public function getReactionTypes(?int $storeId = null): array
    {
        $types = $this->scopeConfig->getValue(
            self::XML_PATH_REACTION_TYPES,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if (empty($types)) {
            return array_keys(self::REACTION_EMOJIS);
        }

        return array_map('trim', explode(',', $types));
    }

    /**
     * Get reaction types with emojis and labels
     *
     * @param int|null $storeId
     * @return array
     */
    public function getReactionTypesWithDetails(?int $storeId = null): array
    {
        $types = $this->getReactionTypes($storeId);
        $result = [];

        foreach ($types as $type) {
            $result[$type] = [
                'emoji' => self::REACTION_EMOJIS[$type] ?? '👍',
                'label' => self::REACTION_LABELS[$type] ?? ucfirst($type),
            ];
        }

        return $result;
    }

    /**
     * Check if reactions should be shown on CMS pages
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isShowOnCmsPages(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_SHOW_ON_CMS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get excluded page identifiers
     *
     * @param int|null $storeId
     * @return array
     */
    public function getExcludedPageIdentifiers(?int $storeId = null): array
    {
        $pages = $this->scopeConfig->getValue(
            self::XML_PATH_EXCLUDED_PAGES,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if (empty($pages)) {
            return [];
        }

        return array_map('trim', preg_split('/\r\n|\r|\n/', $pages));
    }

    /**
     * Check if page is excluded
     *
     * @param string $identifier
     * @param int|null $storeId
     * @return bool
     */
    public function isPageExcluded(string $identifier, ?int $storeId = null): bool
    {
        return in_array($identifier, $this->getExcludedPageIdentifiers($storeId), true);
    }

    /**
     * Get reaction block position
     *
     * @param int|null $storeId
     * @return string
     */
    public function getPosition(?int $storeId = null): string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_POSITION,
            ScopeInterface::SCOPE_STORE,
            $storeId
        ) ?: 'after_content';
    }

    /**
     * Check if reaction counts should be shown
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isShowCounts(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_SHOW_COUNTS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get emoji for reaction type
     *
     * @param string $type
     * @return string
     */
    public function getEmoji(string $type): string
    {
        return self::REACTION_EMOJIS[$type] ?? '👍';
    }

    /**
     * Get label for reaction type
     *
     * @param string $type
     * @return string
     */
    public function getLabel(string $type): string
    {
        return self::REACTION_LABELS[$type] ?? ucfirst($type);
    }
}
