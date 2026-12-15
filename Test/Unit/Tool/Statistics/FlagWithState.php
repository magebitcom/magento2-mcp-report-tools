<?php
/**
 * @author    Magebit <info@magebit.com>
 * @copyright Copyright (c) Magebit, Ltd. (https://magebit.com)
 * @license   MIT
 */
declare(strict_types=1);

namespace Magebit\McpReportTools\Test\Unit\Tool\Statistics;

use Magento\Reports\Model\Flag;

/**
 * Report flag with the magic getLastUpdate() and getState() written out, so a test can mock them
 * on every PHPUnit version.
 */
class FlagWithState extends Flag
{
    /**
     * @return string|null
     */
    public function getLastUpdate()
    {
        $value = $this->getData('last_update');

        return is_string($value) ? $value : null;
    }

    /**
     * @return int|null
     */
    public function getState()
    {
        $value = $this->getData('state');

        return is_numeric($value) ? (int) $value : null;
    }
}
