<?php
/**
 * SomePlus MageContentReactions GetCounts Controller
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Controller\Reaction;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\Result\Json;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Session\SessionManagerInterface;
use Psr\Log\LoggerInterface;
use SomePlus\MageContentReactions\Helper\Config;
use SomePlus\MageContentReactions\Model\ReactionRepository;
use SomePlus\MageContentReactions\Api\Data\ReactionInterface;

/**
 * Class GetCounts
 *
 * AJAX controller for getting reaction counts
 */
class GetCounts implements HttpGetActionInterface
{
    /**
     * @param RequestInterface $request
     * @param JsonFactory $jsonFactory
     * @param CustomerSession $customerSession
     * @param SessionManagerInterface $sessionManager
     * @param Config $config
     * @param ReactionRepository $reactionRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly CustomerSession $customerSession,
        private readonly SessionManagerInterface $sessionManager,
        private readonly Config $config,
        private readonly ReactionRepository $reactionRepository,
        private readonly LoggerInterface $logger
    ) {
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

            // Get request parameters
            $entityType = $this->request->getParam('entity_type', ReactionInterface::ENTITY_TYPE_CMS_PAGE);
            $entityId = (int) $this->request->getParam('entity_id');

            // Validate parameters
            if (!$entityId) {
                return $result->setData([
                    'success' => false,
                    'message' => __('Invalid entity ID.')
                ]);
            }

            // Get reaction counts
            $counts = $this->reactionRepository->getReactionCounts($entityType, $entityId);
            $totalCount = $this->reactionRepository->getTotalCount($entityType, $entityId);

            // Get user's current reaction
            $customerId = $this->customerSession->getCustomerId();
            $sessionId = $customerId ? null : $this->sessionManager->getSessionId();
            
            $userReaction = $this->reactionRepository->getUserReaction(
                $entityType,
                $entityId,
                $sessionId,
                $customerId ? (int) $customerId : null
            );

            return $result->setData([
                'success' => true,
                'counts' => $counts,
                'total_count' => $totalCount,
                'user_reaction' => $userReaction ? $userReaction->getReactionType() : null,
                'reaction_types' => $this->config->getReactionTypesWithDetails()
            ]);

        } catch (\Exception $e) {
            $this->logger->error('Content Reactions GetCounts Error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_params' => $this->request->getParams()
            ]);

            return $result->setData([
                'success' => false,
                'message' => __('An error occurred while fetching reactions.')
            ]);
        }
    }
}
