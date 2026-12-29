<?php
/**
 * EShendetesiaTest.php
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
 * Test the EShendetesia Provider
 */
final class EShendetesiaTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://eshendetesia.com/businesses/qmf-6',
            'https://e-shendetesia.com/businesses/qmf-6',
        ],
        'invalid_urls' => [
            'https://eshendetesia.com/',
            'https://eshendetesia.com/businesses',
        ],
        'normalize_urls' => [
            'http://eshendetesia.com/businesses/qmf-6' => 'https://eshendetesia.com/businesses/qmf-6',
            'https://eshendetesia.com/businesses/qmf-6?utm_source=a' => 'https://eshendetesia.com/businesses/qmf-6',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('EShendetesia', [ 'width' => 480, 'height' => 270]);
    }
}
