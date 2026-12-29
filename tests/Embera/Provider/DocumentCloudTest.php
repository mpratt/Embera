<?php
/**
 * DocumentCloudTest.php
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
 * Test the DocumentCloud Provider
 */
final class DocumentCloudTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://www.documentcloud.org/documents/23988640-gpo-j6-doc-ctrl0000917052_00001-azure/',
        ],
        'invalid_urls' => [
            'https://www.documentcloud.org/',
            'https://www.documentcloud.org/documents/',
        ],
        'normalize_urls' => [
            'http://www.documentcloud.org/documents/23988640-gpo-j6-doc-ctrl0000917052_00001-azure/' => 'https://www.documentcloud.org/documents/23988640-gpo-j6-doc-ctrl0000917052_00001-azure/',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('DocumentCloud', [ 'width' => 480, 'height' => 270]);
    }
}
