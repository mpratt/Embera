<?php
/**
 * RecordSoTest.php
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
 * Test the RecordSo Provider
 */
final class RecordSoTest extends ProviderTester
{
    protected $tasks = [
        'valid_urls' => [
            'https://record.so/r/DeqpqnFyiB',
            'https://record.so/embed/DeqpqnFyiB',
            'https://record.so/p/PWkn0c5xXP',
        ],
        'invalid_urls' => [
            'https://record.so',
            'https://record.so/r',
            'https://record.so/pricing',
        ],
        'normalize_urls' => [
            'http://record.so/r/DeqpqnFyiB/?a=b' => 'https://record.so/r/DeqpqnFyiB',
        ],
    ];

    public function testProvider()
    {
        $this->validateProvider('RecordSo', [ 'width' => 480, 'height' => 270]);
    }
}
