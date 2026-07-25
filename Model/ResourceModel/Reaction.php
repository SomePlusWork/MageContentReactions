<?php
/**
 * SomePlus MageContentReactions Reaction Resource Model
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * Class Reaction
 *
 * Resource model for content reactions
 */
class Reaction extends AbstractDb
{
    /**
     * @var string
     */
    protected $_idFieldName = 'reaction_id';

    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('someplus_content_reactions', 'reaction_id');
    }

    /**
     * Get reaction by entity and user identifier
     *
     * @param string $entityType
     * @param int $entityId
     * @param string|null $sessionId
     * @param int|null $customerId
     * @return array|false
     */
    public function getByEntityAndUser(
        string $entityType,
        int $entityId,
        ?string $sessionId,
        ?int $customerId
    ): array|false {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from($this->getMainTable())
            ->where('entity_type = ?', $entityType)
            ->where('entity_id = ?', $entityId);

        if ($customerId !== null) {
            $select->where('customer_id = ?', $customerId);
        } else {
            $select->where('session_id = ?', $sessionId);
        }

        return $connection->fetchRow($select);
    }

    /**
     * Get reaction counts for an entity
     *
     * @param string $entityType
     * @param int $entityId
     * @return array
     */
    public function getReactionCounts(string $entityType, int $entityId): array
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from($this->getMainTable(), ['reaction_type', 'count' => 'COUNT(*)'])
            ->where('entity_type = ?', $entityType)
            ->where('entity_id = ?', $entityId)
            ->group('reaction_type');

        $result = $connection->fetchPairs($select);
        return $result ?: [];
    }

    /**
     * Get total reaction count for an entity
     *
     * @param string $entityType
     * @param int $entityId
     * @return int
     */
    public function getTotalReactionCount(string $entityType, int $entityId): int
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from($this->getMainTable(), ['count' => 'COUNT(*)'])
            ->where('entity_type = ?', $entityType)
            ->where('entity_id = ?', $entityId);

        return (int) $connection->fetchOne($select);
    }
}
