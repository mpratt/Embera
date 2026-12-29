<?php
/**
 * SlidesflyTest.php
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
 * Test the Slidesfly Provider
 */
final class SlidesflyTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://slidesfly.xyz/d/nlTgWEixO2Ik0wYT9KsLDg',
        ],
        'invalid_urls' => [
            'https://slidesfly.xyz/',
            'https://slidesfly.xyz/d',
        ],
        'normalize_urls' => [
            'http://slidesfly.xyz/d/nlTgWEixO2Ik0wYT9KsLDg' => 'https://slidesfly.xyz/d/nlTgWEixO2Ik0wYT9KsLDg',
            'https://slidesfly.xyz/d/nlTgWEixO2Ik0wYT9KsLDg?utm_source=a' => 'https://slidesfly.xyz/d/nlTgWEixO2Ik0wYT9KsLDg',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Slidesfly', [ 'width' => 480, 'height' => 270]);
    }
}
