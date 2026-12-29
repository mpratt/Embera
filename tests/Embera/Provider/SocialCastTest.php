<?php
/**
 * SocialCastTest.php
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
 * Test the SocialCast Provider
 */
final class SocialCastTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://sandbox.socialcast.se/b/f1b45e51-afb1-46d3-9d08-b661841374ca',
        ],
        'invalid_urls' => [
            'https://sandbox.socialcast.se/',
            'https://sandbox.socialcast.se/b',
        ],
        'normalize_urls' => [
            'http://sandbox.socialcast.se/b/f1b45e51-afb1-46d3-9d08-b661841374ca' => 'https://sandbox.socialcast.se/b/f1b45e51-afb1-46d3-9d08-b661841374ca',
            'https://sandbox.socialcast.se/b/f1b45e51-afb1-46d3-9d08-b661841374ca?utm_source=a' => 'https://sandbox.socialcast.se/b/f1b45e51-afb1-46d3-9d08-b661841374ca',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('SocialCast', [ 'width' => 480, 'height' => 270]);
    }
}
