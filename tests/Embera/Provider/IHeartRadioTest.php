<?php
/**
 * IHeartRadioTest.php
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
 * Test the IHeartRadio Provider
 */
final class IHeartRadioTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.iheart.com/podcast/the-breakfast-club-24992238/',
            'https://www.iheart.com/podcast/the-breakfast-club-24992238/episode/whats-the-flex-75922628/',
            'https://www.iheart.com/podcast/the-breakfast-club-24992238/episode/pandemic-should-nots-75831309/',
        ],
        'invalid_urls' => [
            'https://www.iheart.com/',
            'https://www.iheart.com/podcast/',
            'https://www.iheart.com/live/',
            'https://www.iheart.com/artist/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('IHeartRadio', [ 'width' => 480, 'height' => 270]);
    }

    /**
     * The endpoint might return 404 on this urls outside of the US, that is why
     * only the detection is tested.
     */
    public function testRegionLockedUrlsAreDetected()
    {
        $this->validateUrlDetection('IHeartRadio', [
            'valid_urls' => [
                'https://www.iheart.com/live/z100-1469/',
                'https://www.iheart.com/artist/taylor-swift-33221/',
                'https://www.iheart.com/playlist/90s-hits-312064750-6rCuiif43N2JK3Zze2jN5a/',
                'https://www.iheart.com/favorites/some-user-123/',
            ],
            'invalid_urls' => $this->tasks['invalid_urls'],
        ]);
    }
}
