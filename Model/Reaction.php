<?php
/**
 * SomePlus MageContentReactions Reaction Model
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Model;

use Magento\Framework\Model\AbstractModel;
use SomePlus\MageContentReactions\Api\Data\ReactionInterface;
use SomePlus\MageContentReactions\Model\ResourceModel\Reaction as ReactionResource;

/**
 * Class Reaction
 *
 * Reaction model for content reactions
 */
class Reaction extends AbstractModel implements ReactionInterface
{
    /**
     * @var string
     */
    protected $_eventPrefix = 'someplus_content_reaction';

    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(ReactionResource::class);
    }

    /**
     * @inheritDoc
     */
    public function getReactionId(): ?int
    {
        $id = $this->getData(self::REACTION_ID);
        return $id !== null ? (int) $id : null;
    }

    /**
     * @inheritDoc
     */
    public function setReactionId(int $reactionId): ReactionInterface
    {
        return $this->setData(self::REACTION_ID, $reactionId);
    }

    /**
     * @inheritDoc
     */
    public function getEntityType(): ?string
    {
        return $this->getData(self::ENTITY_TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setEntityType(string $entityType): ReactionInterface
    {
        return $this->setData(self::ENTITY_TYPE, $entityType);
    }

    /**
     * @inheritDoc
     */
    public function getContentEntityId(): ?int
    {
        $id = $this->getData(self::ENTITY_ID);
        return $id !== null ? (int) $id : null;
    }

    /**
     * @inheritDoc
     */
    public function setContentEntityId(int $entityId): ReactionInterface
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritDoc
     */
    public function getReactionType(): ?string
    {
        return $this->getData(self::REACTION_TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setReactionType(string $reactionType): ReactionInterface
    {
        return $this->setData(self::REACTION_TYPE, $reactionType);
    }

    /**
     * @inheritDoc
     */
    public function getSessionId(): ?string
    {
        return $this->getData(self::SESSION_ID);
    }

    /**
     * @inheritDoc
     */
    public function setSessionId(?string $sessionId): ReactionInterface
    {
        return $this->setData(self::SESSION_ID, $sessionId);
    }

    /**
     * @inheritDoc
     */
    public function getCustomerId(): ?int
    {
        $id = $this->getData(self::CUSTOMER_ID);
        return $id !== null ? (int) $id : null;
    }

    /**
     * @inheritDoc
     */
    public function setCustomerId(?int $customerId): ReactionInterface
    {
        return $this->setData(self::CUSTOMER_ID, $customerId);
    }

    /**
     * @inheritDoc
     */
    public function getIpAddress(): ?string
    {
        return $this->getData(self::IP_ADDRESS);
    }

    /**
     * @inheritDoc
     */
    public function setIpAddress(?string $ipAddress): ReactionInterface
    {
        return $this->setData(self::IP_ADDRESS, $ipAddress);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt(): ?string
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt(string $createdAt): ReactionInterface
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt(): ?string
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt(string $updatedAt): ReactionInterface
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}
