<?php
/**
 * SomePlus MageContentReactions Toggle Controller
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Controller\Reaction;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Session\SessionManagerInterface;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;
use Magento\Cms\Api\PageRepositoryInterface;
use Psr\Log\LoggerInterface;
use SomePlus\MageContentReactions\Helper\Config;
use SomePlus\MageContentReactions\Model\ReactionRepository;
use SomePlus\MageContentReactions\Api\Data\ReactionInterface;

/**
 * Class Toggle
 *
 * AJAX controller for toggling reactions with CSRF protection
 */
class Toggle implements HttpPostActionInterface, CsrfAwareActionInterface
{
    /**
     * @param RequestInterface $request
     * @param JsonFactory $jsonFactory
     * @param FormKeyValidator $formKeyValidator
     * @param CustomerSession $customerSession
     * @param SessionManagerInterface $sessionManager
     * @param RemoteAddress $remoteAddress
     * @param PageRepositoryInterface $pageRepository
     * @param Config $config
     * @param ReactionRepository $reactionRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly FormKeyValidator $formKeyValidator,
        private readonly CustomerSession $customerSession,
        private readonly SessionManagerInterface $sessionManager,
        private readonly RemoteAddress $remoteAddress,
        private readonly PageRepositoryInterface $pageRepository,
        private readonly Config $config,
        private readonly ReactionRepository $reactionRepository,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * Create CSRF validation exception
     *
     * @param RequestInterface $request
     * @return InvalidRequestException|null
     */
    public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        $result = $this->jsonFactory->create();
        $result->setData([
            'success' => false,
            'message' => __('Invalid security token. Please refresh the page and try again.')
        ]);
        
        return new InvalidRequestException($result);
    }

    /**
     * Validate CSRF token
     *
     * @param RequestInterface $request
     * @return bool|null
     */
    public function validateForCsrf(RequestInterface $request): ?bool
    {
        return $this->formKeyValidator->validate($request);
    }

    /**
     * Execute action
     *
     * @return Json
     */
    public function execute(): Json
    {
        $result = $this->jsonFactory->create();

        try {
            // Check if module is enabled
            if (!$this->config->isEnabled()) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Reactions are disabled.')
                ]);
            }

            // Check guest access
            $customerId = $this->customerSession->getCustomerId();
            if (!$customerId && !$this->config->isGuestAllowed()) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Please log in to add reactions.'),
                    'require_login' => true
                ]);
            }

            // Get request parameters
            $entityType = $this->request->getParam('entity_type', ReactionInterface::ENTITY_TYPE_CMS_PAGE);
            $entityId = (int) $this->request->getParam('entity_id');
            $reactionType = $this->request->getParam('reaction_type');

            // Validate parameters
            if (!$entityId || !$reactionType) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Invalid request parameters.')
                ]);
            }

            // Validate entity type (whitelist)
            $allowedEntityTypes = [
                ReactionInterface::ENTITY_TYPE_CMS_PAGE,
                ReactionInterface::ENTITY_TYPE_BLOG_POST,
                ReactionInterface::ENTITY_TYPE_PRODUCT
            ];
            if (!in_array($entityType, $allowedEntityTypes, true)) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Invalid entity type.')
                ]);
            }

            // Validate that the entity exists
            if (!$this->validateEntityExists($entityType, $entityId)) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Content not found.')
                ]);
            }

            // Validate reaction type
            $allowedTypes = $this->config->getReactionTypes();
            if (!in_array($reactionType, $allowedTypes, true)) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Invalid reaction type.')
                ]);
            }

            // Get session and IP info
            $sessionId = $customerId ? null : $this->sessionManager->getSessionId();
            $ipAddress = $this->remoteAddress->getRemoteAddress();

            // Toggle the reaction
            $toggleResult = $this->reactionRepository->toggle(
                $entityType,
                $entityId,
                $reactionType,
                $sessionId,
                $customerId ? (int) $customerId : null,
                $ipAddress
            );

            // Get updated counts
            $counts = $this->reactionRepository->getReactionCounts($entityType, $entityId);
            $totalCount = $this->reactionRepository->getTotalCount($entityType, $entityId);

            // Get user's current reaction
            $userReaction = $this->reactionRepository->getUserReaction(
                $entityType,
                $entityId,
                $sessionId,
                $customerId ? (int) $customerId : null
            );

            return $result->setData([
                'success' => true,
                'action' => $toggleResult['action'],
                'reaction_type' => $toggleResult['reaction_type'],
                'old_reaction_type' => $toggleResult['old_reaction_type'] ?? null,
                'counts' => $counts,
                'total_count' => $totalCount,
                'user_reaction' => $userReaction ? $userReaction->getReactionType() : null,
                'message' => $this->getActionMessage($toggleResult['action'], $reactionType)
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Content Reactions Toggle Error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_params' => $this->request->getParams()
            ]);

            return $result->setData([
                'success' => false,
                'message' => __('An error occurred while processing your reaction.')
            ]);
        }
    }

    /**
     * Validate that the entity exists
     *
     * @param string $entityType
     * @param int $entityId
     * @return bool
     */
    private function validateEntityExists(string $entityType, int $entityId): bool
    {
        try {
            switch ($entityType) {
                case ReactionInterface::ENTITY_TYPE_CMS_PAGE:
                    /** @var \Magento\Cms\Model\Page $page */
                    $page = $this->pageRepository->getById($entityId);
                    return (bool) $page->isActive();
                    
                // Add other entity type validations as needed
                case ReactionInterface::ENTITY_TYPE_BLOG_POST:
                case ReactionInterface::ENTITY_TYPE_PRODUCT:
                    // For now, allow these types without validation
                    // Implement when these features are added
                    return true;
                    
                default:
                    return false;
            }
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get action message
     *
     * @param string $action
     * @param string $reactionType
     * @return \Magento\Framework\Phrase
     */
    private function getActionMessage(string $action, string $reactionType): \Magento\Framework\Phrase
    {
        $emoji = $this->config->getEmoji($reactionType);
        
        return match ($action) {
            'added' => __('You reacted with %1', $emoji),
            'removed' => __('Reaction removed'),
            'changed' => __('Reaction changed to %1', $emoji),
            default => __('Reaction updated')
        };
    }
}
