<?php
/**
 * SomePlus MageContentReactions Reaction Interface
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Api\Data;

/**
 * Interface ReactionInterface
 *
 * Defines the data structure for content reactions
 */
interface ReactionInterface
{
    public const REACTION_ID = 'reaction_id';
    public const ENTITY_TYPE = 'entity_type';
    public const ENTITY_ID = 'entity_id';
    public const REACTION_TYPE = 'reaction_type';
    public const SESSION_ID = 'session_id';
    public const CUSTOMER_ID = 'customer_id';
    public const IP_ADDRESS = 'ip_address';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    // Entity types
    public const ENTITY_TYPE_CMS_PAGE = 'cms_page';
    public const ENTITY_TYPE_BLOG_POST = 'blog_post';
    public const ENTITY_TYPE_PRODUCT = 'product';

    // Reaction types
    public const REACTION_LIKE = 'like';
    public const REACTION_LOVE = 'love';
    public const REACTION_HAHA = 'haha';
    public const REACTION_WOW = 'wow';
    public const REACTION_SAD = 'sad';
    public const REACTION_CELEBRATE = 'celebrate';

    /**
     * Get reaction ID
     *
     * @return int|null
     */
    public function getReactionId(): ?int;

    /**
     * Set reaction ID
     *
     * @param int $reactionId
     * @return self
     */
    public function setReactionId(int $reactionId): self;

    /**
     * Get entity type
     *
     * @return string|null
     */
    public function getEntityType(): ?string;

    /**
     * Set entity type
     *
     * @param string $entityType
     * @return self
     */
    public function setEntityType(string $entityType): self;

    /**
     * Get content entity ID
     *
     * @return int|null
     */
    public function getContentEntityId(): ?int;

    /**
     * Set content entity ID
     *
     * @param int $entityId
     * @return self
     */
    public function setContentEntityId(int $entityId): self;

    /**
     * Get reaction type
     *
     * @return string|null
     */
    public function getReactionType(): ?string;

    /**
     * Set reaction type
     *
     * @param string $reactionType
     * @return self
     */
    public function setReactionType(string $reactionType): self;

    /**
     * Get session ID
     *
     * @return string|null
     */
    public function getSessionId(): ?string;

    /**
     * Set session ID
     *
     * @param string|null $sessionId
     * @return self
     */
    public function setSessionId(?string $sessionId): self;

    /**
     * Get customer ID
     *
     * @return int|null
     */
    public function getCustomerId(): ?int;

    /**
     * Set customer ID
     *
     * @param int|null $customerId
     * @return self
     */
    public function setCustomerId(?int $customerId): self;

    /**
     * Get IP address
     *
     * @return string|null
     */
    public function getIpAddress(): ?string;

    /**
     * Set IP address
     *
     * @param string|null $ipAddress
     * @return self
     */
    public function setIpAddress(?string $ipAddress): self;

    /**
     * Get created at timestamp
     *
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * Set created at timestamp
     *
     * @param string $createdAt
     * @return self
     */
    public function setCreatedAt(string $createdAt): self;

    /**
     * Get updated at timestamp
     *
     * @return string|null
     */
    public function getUpdatedAt(): ?string;

    /**
     * Set updated at timestamp
     *
     * @param string $updatedAt
     * @return self
     */
    public function setUpdatedAt(string $updatedAt): self;
}
