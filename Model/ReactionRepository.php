<?php
/**
 * SomePlus MageContentReactions Reaction Repository
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Model;

use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use SomePlus\MageContentReactions\Api\Data\ReactionInterface;
use SomePlus\MageContentReactions\Model\ResourceModel\Reaction as ReactionResource;
use SomePlus\MageContentReactions\Model\ResourceModel\Reaction\CollectionFactory;
use SomePlus\MageContentReactions\Model\ReactionFactory;

/**
 * Class ReactionRepository
 *
 * Repository for managing content reactions
 */
class ReactionRepository
{
    /**
     * @param ReactionResource $resource
     * @param ReactionFactory $reactionFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        private readonly ReactionResource $resource,
        private readonly ReactionFactory $reactionFactory,
        private readonly CollectionFactory $collectionFactory
    ) {
    }

    /**
     * Save reaction
     *
     * @param ReactionInterface $reaction
     * @return ReactionInterface
     * @throws CouldNotSaveException
     */
    public function save(ReactionInterface $reaction): ReactionInterface
    {
        try {
            /** @var \Magento\Framework\Model\AbstractModel $reactionModel */
            $reactionModel = $reaction;
            $this->resource->save($reactionModel);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(
                __('Could not save reaction: %1', $e->getMessage()),
                $e
            );
        }
        return $reaction;
    }

    /**
     * Get reaction by ID
     *
     * @param int $reactionId
     * @return ReactionInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $reactionId): ReactionInterface
    {
        $reaction = $this->reactionFactory->create();
        /** @var \Magento\Framework\Model\AbstractModel $reactionModel */
        $reactionModel = $reaction;
        $this->resource->load($reactionModel, $reactionId);
        if (!$reaction->getReactionId()) {
            throw new NoSuchEntityException(
                __('Reaction with id "%1" does not exist.', $reactionId)
            );
        }
        return $reaction;
    }

    /**
     * Delete reaction
     *
     * @param ReactionInterface $reaction
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(ReactionInterface $reaction): bool
    {
        try {
            /** @var \Magento\Framework\Model\AbstractModel $reactionModel */
            $reactionModel = $reaction;
            $this->resource->delete($reactionModel);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(
                __('Could not delete reaction: %1', $e->getMessage()),
                $e
            );
        }
        return true;
    }

    /**
     * Delete reaction by ID
     *
     * @param int $reactionId
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $reactionId): bool
    {
        return $this->delete($this->getById($reactionId));
    }

    /**
     * Get user's reaction for an entity
     *
     * @param string $entityType
     * @param int $entityId
     * @param string|null $sessionId
     * @param int|null $customerId
     * @return ReactionInterface|null
     */
    public function getUserReaction(
        string $entityType,
        int $entityId,
        ?string $sessionId,
        ?int $customerId
    ): ?ReactionInterface {
        $data = $this->resource->getByEntityAndUser($entityType, $entityId, $sessionId, $customerId);
        if ($data) {
            $reaction = $this->reactionFactory->create();
            $reaction->setData($data);
            return $reaction;
        }
        return null;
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
        return $this->resource->getReactionCounts($entityType, $entityId);
    }

    /**
     * Get total reaction count for an entity
     *
     * @param string $entityType
     * @param int $entityId
     * @return int
     */
    public function getTotalCount(string $entityType, int $entityId): int
    {
        return $this->resource->getTotalReactionCount($entityType, $entityId);
    }

    /**
     * Toggle reaction - add or remove/change reaction
     *
     * @param string $entityType
     * @param int $entityId
     * @param string $reactionType
     * @param string|null $sessionId
     * @param int|null $customerId
     * @param string|null $ipAddress
     * @return array ['action' => 'added'|'removed'|'changed', 'reaction_type' => string]
     * @throws CouldNotSaveException
     * @throws CouldNotDeleteException
     */
    public function toggle(
        string $entityType,
        int $entityId,
        string $reactionType,
        ?string $sessionId,
        ?int $customerId,
        ?string $ipAddress = null
    ): array {
        $existingReaction = $this->getUserReaction($entityType, $entityId, $sessionId, $customerId);

        if ($existingReaction) {
            if ($existingReaction->getReactionType() === $reactionType) {
                // Same reaction type - remove it
                $this->delete($existingReaction);
                return ['action' => 'removed', 'reaction_type' => $reactionType];
            } else {
                // Different reaction type - change it
                $oldType = $existingReaction->getReactionType();
                $existingReaction->setReactionType($reactionType);
                $this->save($existingReaction);
                return [
                    'action' => 'changed',
                    'reaction_type' => $reactionType,
                    'old_reaction_type' => $oldType
                ];
            }
        }

        // No existing reaction - add new one
        $reaction = $this->reactionFactory->create();
        $reaction->setEntityType($entityType)
            ->setContentEntityId($entityId)
            ->setReactionType($reactionType)
            ->setSessionId($sessionId)
            ->setCustomerId($customerId)
            ->setIpAddress($ipAddress);
        $this->save($reaction);

        return ['action' => 'added', 'reaction_type' => $reactionType];
    }
}
