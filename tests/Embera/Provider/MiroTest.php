<?php
/**
 * MiroTest.php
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
 * Test the Miro Provider
 */
final class MiroTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://miro.com/app/board/uXjVPZH3NrA=',
        ],
        'invalid_urls' => [
            'https://miro.com/',
            'https://miro.com/video-player/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Miro', [ 'width' => 480, 'height' => 270]);
    }

    /** There is no public recording, only the detection and the endpoint are tested */
    public function testRecordingsUseTheirOwnEndpoint()
    {
        $this->validateUrlDetection('Miro', [
            'valid_urls' => [
                'https://miro.com/video-player/1234567890',
            ],
            'invalid_urls' => $this->tasks['invalid_urls'],
        ]);

        $provider = new Miro('https://miro.com/video-player/1234567890');
        $this->assertEquals('https://miro.com/video-player/oembed', $provider->getEndpoint());

        $provider = new Miro('https://miro.com/app/board/uXjVPZH3NrA=');
        $this->assertEquals('https://miro.com/api/v1/oembed', $provider->getEndpoint());
    }
}
