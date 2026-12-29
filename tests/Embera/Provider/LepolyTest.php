<?php
/**
 * LepolyTest.php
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
 * Test the Lepoly Provider
 */
final class LepolyTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://lepoly.com/demo/assets/01a1da95-7968-759c-b5c0-b32a4c8e1946',
        ],
        'invalid_urls' => [
            'https://lepoly.com/',
            'https://lepoly.com/demo',
            'https://lepoly.com/demo/assets',
        ],
        'normalize_urls' => [
            'http://lepoly.com/demo/assets/01a1da95-7968-759c-b5c0-b32a4c8e1946' => 'https://lepoly.com/demo/assets/01a1da95-7968-759c-b5c0-b32a4c8e1946',
            'https://lepoly.com/demo/assets/01a1da95-7968-759c-b5c0-b32a4c8e1946?utm_source=a' => 'https://lepoly.com/demo/assets/01a1da95-7968-759c-b5c0-b32a4c8e1946',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('Lepoly', [ 'width' => 480, 'height' => 270]);
    }
}
