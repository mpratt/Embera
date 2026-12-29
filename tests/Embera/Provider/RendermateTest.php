<?php
/**
 * RendermateTest.php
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
 * Test the Rendermate Provider
 */
final class RendermateTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://rendermate.com/link/lnk_01M8Y344TEEMTS3C96QSMJ701A',
        ],
        'invalid_urls' => [
            'https://rendermate.com/',
            'https://rendermate.com/link',
        ],
        'normalize_urls' => [
            'http://rendermate.com/link/lnk_01M8Y344TEEMTS3C96QSMJ701A' => 'https://rendermate.com/link/lnk_01M8Y344TEEMTS3C96QSMJ701A',
            'https://rendermate.com/link/lnk_01M8Y344TEEMTS3C96QSMJ701A?utm_source=a' => 'https://rendermate.com/link/lnk_01M8Y344TEEMTS3C96QSMJ701A',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Rendermate', [ 'width' => 480, 'height' => 270]);
    }
}
