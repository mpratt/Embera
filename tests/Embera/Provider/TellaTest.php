<?php
/**
 * TellaTest.php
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
 * Test the Tella Provider
 */
final class TellaTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.tella.com/video/cmd8smb6p002w0bl87ghw7ndy/view',
            'https://www.tella.tv/video/cmd8smb6p002w0bl87ghw7ndy/view',
        ],
        'invalid_urls' => [
            'https://www.tella.com',
            'https://www.tella.com/video',
            'https://www.tella.com/pricing',
            'https://tella.video/',
        ],
        'normalize_urls' => [
            'http://www.tella.com/video/cmd8smb6p002w0bl87ghw7ndy/view/?a=b' => 'https://www.tella.com/video/cmd8smb6p002w0bl87ghw7ndy/view',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Tella', [ 'width' => 480, 'height' => 270]);
    }
}
