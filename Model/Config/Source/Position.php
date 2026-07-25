<?php
/**
 * SomePlus MageContentReactions Position Source
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 * @author    SomePlus
 * @copyright Copyright (c) 2024 SomePlus
 * @license   https://someplus.work/license Commercial License
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Class Position
 *
 * Source model for reaction block position options
 */
class Position implements OptionSourceInterface
{
    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'after_content', 'label' => __('After Content')],
            ['value' => 'before_content', 'label' => __('Before Content')],
        ];
    }
}
