<?php
/**
 * BornetubeTest.php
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
 * Test the Bornetube Provider
 */
final class BornetubeTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.bornetube.dk/media/1345406/91hxqgvbcdn32niy9d4hq8r4dxyg8xvb1ebm719f',
        ],
        'invalid_urls' => [
            'https://www.bornetube.dk/',
            'https://www.bornetube.dk/media/',
        ],
        'normalize_urls' => [
            'http://www.bornetube.dk/media/1345406/91hxqgvbcdn32niy9d4hq8r4dxyg8xvb1ebm719f' => 'https://www.bornetube.dk/media/1345406/91hxqgvbcdn32niy9d4hq8r4dxyg8xvb1ebm719f',
            'https://www.bornetube.dk/media/1345406/91hxqgvbcdn32niy9d4hq8r4dxyg8xvb1ebm719f?utm_source=a' => 'https://www.bornetube.dk/media/1345406/91hxqgvbcdn32niy9d4hq8r4dxyg8xvb1ebm719f',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Bornetube', [ 'width' => 480, 'height' => 270]);
    }
}
