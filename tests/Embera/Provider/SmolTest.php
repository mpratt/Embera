<?php
/**
 * SmolTest.php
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
 * Test the Smol Provider
 */
final class SmolTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://smol.xyz/025d00727202437e4a2cba22ed3e0b9a5e39daaa09ed7fc550e6b0ff742f00eb',
        ],
        'invalid_urls' => [
            'https://smol.xyz/',
            'https://smol.xyz/other',
        ],
        'normalize_urls' => [
            'http://smol.xyz/025d00727202437e4a2cba22ed3e0b9a5e39daaa09ed7fc550e6b0ff742f00eb' => 'https://smol.xyz/025d00727202437e4a2cba22ed3e0b9a5e39daaa09ed7fc550e6b0ff742f00eb',
            'https://smol.xyz/025d00727202437e4a2cba22ed3e0b9a5e39daaa09ed7fc550e6b0ff742f00eb?utm_source=a' => 'https://smol.xyz/025d00727202437e4a2cba22ed3e0b9a5e39daaa09ed7fc550e6b0ff742f00eb',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Smol', [ 'width' => 480, 'height' => 270]);
    }
}
