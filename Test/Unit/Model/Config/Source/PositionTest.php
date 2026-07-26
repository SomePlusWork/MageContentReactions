<?php
/**
 * SomePlus MageContentReactions Position Source Test
 *
 * @category  SomePlus
 * @package   SomePlus_MageContentReactions
 */

declare(strict_types=1);

namespace SomePlus\MageContentReactions\Test\Unit\Model\Config\Source;

use PHPUnit\Framework\TestCase;
use SomePlus\MageContentReactions\Model\Config\Source\Position;

class PositionTest extends TestCase
{
    /**
     * Test toOptionArray returns valid option structure
     */
    public function testToOptionArray(): void
    {
        $source = new Position();
        $options = $source->toOptionArray();

        $this->assertIsArray($options);
        $this->assertCount(2, $options);
        $this->assertEquals('after_content', $options[0]['value']);
        $this->assertEquals('before_content', $options[1]['value']);
    }
}
