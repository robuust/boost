<?php

namespace Robuust\Boost\Tests;

use Illuminate\Container\Container;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Robuust\Boost\Boost\Tools\SearchCraftDocs;
use Robuust\Boost\Stack;

/**
 * Craft docs responses as read by Laravel Boost's tool executor.
 *
 * @internal
 */
final class BoostToolTest extends TestCase
{
    private ?Container $previous = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->previous = Container::getInstance();
        $container = new Container();
        $container->instance('config', new class {
            public function get(string $key, mixed $default = null): mixed
            {
                return $default;
            }
        });
        Container::setInstance($container);

        putenv('ROBUUST_DOCS_BASE_URL=file://'.self::fixture('docs'));
        Stack::useRoot($this->project('craft5'));
    }

    protected function tearDown(): void
    {
        Container::setInstance($this->previous);

        parent::tearDown();
    }

    public function testResultCarriesJsonTextInTheBoostExecutorResponse(): void
    {
        $result = $this->call(['query' => 'cache tag']);

        self::assertFalse($result->isError());
        $content = $this->decode($result);
        self::assertSame('5', $content->requested_major);
        self::assertSame('5', $content->served_major);
        self::assertSame('docs/5.x/reference/twig/tags.md', $content->results[0]->path);

        $missing = $this->call(['query' => 'cache tag', 'major' => 6]);
        self::assertFalse($missing->isError());
        $missingContent = $this->decode($missing);
        self::assertNull($missingContent->served_major);
        self::assertSame([], $missingContent->results);
    }

    public function testErrorCarriesJsonTextInTheBoostExecutorResponse(): void
    {
        $error = $this->call(['query' => '   ']);

        self::assertTrue($error->isError());
        self::assertSame('query is required.', $this->decode($error)->error);
    }

    /**
     * @param array<string, mixed> $arguments
     *
     * @return Response
     */
    private function call(array $arguments): Response
    {
        return (new SearchCraftDocs())->handle(new Request($arguments));
    }

    /**
     * @param Response $response
     *
     * @return \stdClass
     */
    private function decode(Response $response): \stdClass
    {
        $content = $response->content()->toTool(new SearchCraftDocs());
        self::assertSame('text', $content['type']);
        self::assertIsString($content['text']);

        $decoded = json_decode($content['text']);
        self::assertInstanceOf(\stdClass::class, $decoded);

        return $decoded;
    }
}
