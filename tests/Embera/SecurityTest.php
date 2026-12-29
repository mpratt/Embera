<?php
/**
 * SecurityTest.php
 *
 * @package Embera
 * @author Michael Pratt <yo@michael-pratt.com>
 * @link   http://www.michael-pratt.com/
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Embera;

use Embera\Http\HttpClientInterface;
use Embera\ProviderCollection\DefaultProviderCollection;
use PHPUnit\Framework\TestCase;

/**
 * Regression tests: the host of an oembed request must always belong to the
 * provider and a url must never break out of the generated html.
 */
final class SecurityTest extends TestCase
{
    /** Urls that tried to choose the host where the oembed request is sent */
    public function testUntrustedUrlsCannotChooseTheEndpointHost()
    {
        $urls = [
            'https://a.medialab.co.attacker.test/medialab.co/share/watch/b',
            'https://a.medialab.app.attacker.test/medialab.app/share/watch/b',
            'https://a.medialab.co.attacker.test/share/watch/b',
            'https://a.pitchhub.com.attacker.test/player.pitchhub.com/x/public/player/y',
            'https://x.didacte.com/a//localhost:8443/.didacte.com/a/course/1',
            'https://x.didacte.com/a//2130706433:8443/.didacte.com/a/course/1',
            'https://x.slateapp.com/a//localhost:8443/.slateapp.com/work/1',
        ];

        foreach ($urls as $url) {
            $collection = new DefaultProviderCollection();
            $this->assertEmpty($collection->findProviders([$url]), $url . ' should not match a provider');
        }
    }

    public function testDynamicEndpointsStillWork()
    {
        $urls = [
            'https://a.medialab.co/share/watch/b' => 'https://a.medialab.co/api/oembed/?format=json',
            'https://a.medialab.app/share/social/b' => 'https://a.medialab.app/api/oembed/?format=json',
            'https://player.pitchhub.com/en/public/player/y' => 'https://player.pitchhub.com/en/public/oembed?format=json',
            'https://player-dev.pitchhub.com/en/public/player/y' => 'https://player-dev.pitchhub.com/en/public/oembed?format=json',
            'https://x.didacte.com/a/course/1' => 'https://x.didacte.com/cards/oembed?format=json',
            'https://x.slateapp.com/work/1' => 'https://x.slateapp.com/api/v2/oembed?format=json',
        ];

        foreach ($urls as $url => $endpoint) {
            $collection = new DefaultProviderCollection();
            $providers = $collection->findProviders([$url]);
            $this->assertCount(1, $providers, $url);
            $this->assertEquals($endpoint, current($providers)->getEndpoint());
        }
    }

    public function testWildcardHostsMatchTheWholeHost()
    {
        $collection = new DefaultProviderCollection();
        $this->assertEmpty($collection->findProviders(['https://staff.tumblr.com.attacker.test/tumblr.com/post/123/title']));
        $this->assertCount(1, $collection->findProviders(['https://staff.tumblr.com/post/123/title']));
    }

    public function testHostsWithInvalidCharactersAreRejected()
    {
        $urls = [
            'https://attacker.test\\.matterport.com/show?m=uFiBguoZ7dP',
            'https://attacker.test\\.codesandbox.io/embed/musing-kare-4fblz',
            'https://attacker.test\\.flourish.studio/visualisation/47988/',
            'https://attacker.test\\.kirim.email/form/205c01c4-88d9-4036-a326-20d87a996513',
            'https://attacker.test\\.ustudio.com/embed/DhExfAxGHFYz/U8X71S93cklU',
            'https://attacker.test\\.zingsoft.com/demos/view/1PFW8TP3',
            'https://attacker.test&sol;.matterport.com/show?m=uFiBguoZ7dP',
            'https://attacker.test%2f.matterport.com/show?m=uFiBguoZ7dP',
        ];

        foreach ($urls as $url) {
            $collection = new DefaultProviderCollection();
            $this->assertEmpty($collection->findProviders([$url]), $url . ' should not match a provider');
        }

        $collection = new DefaultProviderCollection();
        $this->assertCount(1, $collection->findProviders(['https://my.matterport.com/show?m=uFiBguoZ7dP']));
        $this->assertCount(1, $collection->findProviders(['https://some_blog-name.tumblr.com/post/123/title']));
    }

    public function testUrlsCannotInjectAttributesOnFakeResponses()
    {
        $http = new class implements HttpClientInterface {
            public function setConfig(array $config = []) {}
            public function fetch($url, array $params = [])
            {
                return 'not json';
            }
        };

        $embera = new Embera([], null, $http);
        $html = $embera->autoEmbed('https://www.youtube.com/shorts/a"onload=alert`1`//x');

        $this->assertStringContainsString('<iframe', $html);
        $this->assertStringNotContainsString('"onload', $html);
        $this->assertStringContainsString('%22onload', $html);
    }
}
