<?php
/**
 * InstaBidsTest.php
 *
 * @package Embera
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Embera\Provider;

use Embera\ProviderTester;

/**
 * Test the InstaBids Provider
 */
final class InstaBidsTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://instabids.ai/us/calculators/paint',
            'https://instabids.ai/us/scope-checklists/contractor-bid-sheet-builder',
        ],
        'invalid_urls' => [
            'https://instabids.ai/',
            'https://instabids.ai/us/calculators',
        ],
        'normalize_urls' => [
            'http://instabids.ai/us/calculators/paint' => 'https://instabids.ai/us/calculators/paint',
            'https://instabids.ai/us/calculators/paint?utm_source=a' => 'https://instabids.ai/us/calculators/paint',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('InstaBids', [ 'width' => 480, 'height' => 270]);
    }
}
