<?php
/**
 * MoobTest.php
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
 * Test the Moob Provider
 */
final class MoobTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://moob.app/p/7e2nagb7/moob-for-web-beta-is-now-live',
        ],
        'invalid_urls' => [
            'https://moob.app/',
            'https://moob.app/@moob',
        ],
        'normalize_urls' => [
            'http://moob.app/p/7e2nagb7/moob-for-web-beta-is-now-live' => 'https://moob.app/p/7e2nagb7/moob-for-web-beta-is-now-live',
            'https://moob.app/p/7e2nagb7/moob-for-web-beta-is-now-live?utm_source=a' => 'https://moob.app/p/7e2nagb7/moob-for-web-beta-is-now-live',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Moob', [ 'width' => 480, 'height' => 270]);
    }
}
