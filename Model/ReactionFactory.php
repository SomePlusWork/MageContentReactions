<?php
/**
 * SomePlus MageContentReactions Reaction Factory
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Model;

use Magento\Framework\ObjectManagerInterface;

/**
 * Factory class for Reaction model
 */
class ReactionFactory
{
    /**
     * @var ObjectManagerInterface
     */
    private ObjectManagerInterface $objectManager;

    /**
     * @param ObjectManagerInterface $objectManager
     */
    public function __construct(ObjectManagerInterface $objectManager)
    {
        $this->objectManager = $objectManager;
    }

    /**
     * Create class instance with specified parameters
     *
     * @param array $data
     * @return Reaction
     */
    public function create(array $data = []): Reaction
    {
        return $this->objectManager->create(Reaction::class, $data);
    }
}
