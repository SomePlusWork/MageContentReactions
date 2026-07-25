<?php
/**
 * SomePlus MageContentReactions Reaction Collection
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Model\ResourceModel\Reaction;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use SomePlus\MageContentReactions\Model\Reaction;
use SomePlus\MageContentReactions\Model\ResourceModel\Reaction as ReactionResource;

/**
 * Class Collection
 *
 * Collection for content reactions
 */
class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'reaction_id';

    /**
     * Initialize collection
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Reaction::class, ReactionResource::class);
    }

    /**
     * Filter by entity
     *
     * @param string $entityType
     * @param int $entityId
     * @return self
     */
    public function filterByEntity(string $entityType, int $entityId): self
    {
        $this->addFieldToFilter('entity_type', $entityType);
        $this->addFieldToFilter('entity_id', $entityId);
        return $this;
    }

    /**
     * Filter by reaction type
     *
     * @param string $reactionType
     * @return self
     */
    public function filterByReactionType(string $reactionType): self
    {
        $this->addFieldToFilter('reaction_type', $reactionType);
        return $this;
    }

    /**
     * Filter by customer
     *
     * @param int $customerId
     * @return self
     */
    public function filterByCustomer(int $customerId): self
    {
        $this->addFieldToFilter('customer_id', $customerId);
        return $this;
    }

    /**
     * Filter by session
     *
     * @param string $sessionId
     * @return self
     */
    public function filterBySession(string $sessionId): self
    {
        $this->addFieldToFilter('session_id', $sessionId);
        return $this;
    }
}
