<?php
/**
 * SomePlus MageContentReactions Reactions Block
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Cms\Model\Page as CmsPage;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Session\SessionManagerInterface;
use SomePlus\MageContentReactions\Helper\Config;
use SomePlus\MageContentReactions\Model\ReactionRepository;
use SomePlus\MageContentReactions\Api\Data\ReactionInterface;

/**
 * Class Reactions
 *
 * Block for displaying content reactions
 */
class Reactions extends Template
{
    /**
     * @var string
     */
    protected $_template = 'SomePlus_MageContentReactions::reactions.phtml';

    /**
     * @var array|null
     */
    protected ?array $reactionCounts = null;

    /**
     * @var string|null
     */
    protected ?string $userReaction = null;

    /**
     * @var bool
     */
    protected bool $dataLoaded = false;

    /**
     * @param Context $context
     * @param CmsPage $cmsPage
     * @param CustomerSession $customerSession
     * @param SessionManagerInterface $sessionManager
     * @param Config $config
     * @param ReactionRepository $reactionRepository
     * @param array $data
     */
    public function __construct(
        Context $context,
        private readonly CmsPage $cmsPage,
        private readonly CustomerSession $customerSession,
        private readonly SessionManagerInterface $sessionManager,
        private readonly Config $config,
        private readonly ReactionRepository $reactionRepository,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Check if block should be rendered
     *
     * @return bool
     */
    public function shouldRender(): bool
    {
        if (!$this->config->isEnabled()) {
            return false;
        }

        if (!$this->config->isShowOnCmsPages()) {
            return false;
        }

        $pageIdentifier = $this->cmsPage->getIdentifier();
        if ($this->config->isPageExcluded($pageIdentifier)) {
            return false;
        }

        return (bool) $this->getEntityId();
    }

    /**
     * Get entity type
     *
     * @return string
     */
    public function getEntityType(): string
    {
        return $this->getData('entity_type') ?: ReactionInterface::ENTITY_TYPE_CMS_PAGE;
    }

    /**
     * Get entity ID
     *
     * @return int
     */
    public function getEntityId(): int
    {
        $entityId = $this->getData('entity_id');
        if ($entityId) {
            return (int) $entityId;
        }

        // Default to current CMS page
        return (int) $this->cmsPage->getId();
    }

    /**
     * Get available reaction types with details
     *
     * @return array
     */
    public function getReactionTypes(): array
    {
        return $this->config->getReactionTypesWithDetails();
    }

    /**
     * Load reaction data
     *
     * @return void
     */
    private function loadData(): void
    {
        if ($this->dataLoaded) {
            return;
        }

        $entityType = $this->getEntityType();
        $entityId = $this->getEntityId();

        // Get reaction counts
        $this->reactionCounts = $this->reactionRepository->getReactionCounts($entityType, $entityId);

        // Get user's reaction
        $customerId = $this->customerSession->getCustomerId();
        $sessionId = $customerId ? null : $this->sessionManager->getSessionId();

        $userReactionObj = $this->reactionRepository->getUserReaction(
            $entityType,
            $entityId,
            $sessionId,
            $customerId ? (int) $customerId : null
        );

        $this->userReaction = $userReactionObj ? $userReactionObj->getReactionType() : null;
        $this->dataLoaded = true;
    }

    /**
     * Get reaction counts
     *
     * @return array
     */
    public function getReactionCounts(): array
    {
        $this->loadData();
        return $this->reactionCounts ?? [];
    }

    /**
     * Get count for specific reaction type
     *
     * @param string $type
     * @return int
     */
    public function getReactionCount(string $type): int
    {
        $counts = $this->getReactionCounts();
        return isset($counts[$type]) ? (int) $counts[$type] : 0;
    }

    /**
     * Get user's current reaction type
     *
     * @return string|null
     */
    public function getUserReaction(): ?string
    {
        $this->loadData();
        return $this->userReaction;
    }

    /**
     * Check if user has reacted with specific type
     *
     * @param string $type
     * @return bool
     */
    public function hasUserReacted(string $type): bool
    {
        return $this->getUserReaction() === $type;
    }

    /**
     * Get total reaction count
     *
     * @return int
     */
    public function getTotalCount(): int
    {
        return array_sum($this->getReactionCounts());
    }

    /**
     * Check if counts should be shown
     *
     * @return bool
     */
    public function shouldShowCounts(): bool
    {
        return $this->config->isShowCounts();
    }

    /**
     * Check if guest reactions are allowed
     *
     * @return bool
     */
    public function isGuestAllowed(): bool
    {
        return $this->config->isGuestAllowed();
    }

    /**
     * Check if user is logged in
     *
     * @return bool
     */
    public function isLoggedIn(): bool
    {
        return $this->customerSession->isLoggedIn();
    }

    /**
     * Get toggle URL
     *
     * @return string
     */
    public function getToggleUrl(): string
    {
        return $this->getUrl('contentreactions/reaction/toggle');
    }

    /**
     * Get counts URL
     *
     * @return string
     */
    public function getCountsUrl(): string
    {
        return $this->getUrl('contentreactions/reaction/getCounts');
    }

    /**
     * Get JSON config for JavaScript
     *
     * @return string
     */
    public function getJsonConfig(): string
    {
        return json_encode([
            'entityType' => $this->getEntityType(),
            'entityId' => $this->getEntityId(),
            'toggleUrl' => $this->getToggleUrl(),
            'countsUrl' => $this->getCountsUrl(),
            'reactionTypes' => $this->getReactionTypes(),
            'counts' => $this->getReactionCounts(),
            'userReaction' => $this->getUserReaction(),
            'showCounts' => $this->shouldShowCounts(),
            'isLoggedIn' => $this->isLoggedIn(),
            'guestAllowed' => $this->isGuestAllowed(),
        ]);
    }
}
