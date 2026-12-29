<?php
/**
 * AIStockRadars.php
 *
 * @package Embera
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Embera\Provider;

use Embera\Url;

/**
 * AIStockRadars Provider
 * Company pages with AI generated stock ratings.
 *
 * @link https://www.aistockradars.com
 */
class AIStockRadars extends ProviderAdapter implements ProviderInterface
{
    /** inline {@inheritdoc} */
    protected $endpoint = 'https://www.aistockradars.com/api/oembed?format=json';

    /** inline {@inheritdoc} */
    protected static $hosts = [
        'aistockradars.com'
    ];

    /**
     * The endpoint returns an error when the embed doesnt fit in the given size
     *
     * @var array
     */
    protected $allowedParams = [];

    /** inline {@inheritdoc} */
    protected $httpsSupport = true;

    /** inline {@inheritdoc} */
    protected $responsiveSupport = false;

    /** inline {@inheritdoc} */
    public function validateUrl(Url $url)
    {
        return (bool) (preg_match('~aistockradars\.com/company/([^/]+)$~i', (string) $url));
    }

    /** inline {@inheritdoc} */
    public function normalizeUrl(Url $url)
    {
        $url->convertToHttps();
        $url->removeQueryString();
        $url->removeLastSlash();

        return $url;
    }
}
