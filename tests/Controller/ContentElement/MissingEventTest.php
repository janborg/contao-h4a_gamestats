<?php

declare(strict_types=1);

/*
 * This file is part of contao-h4a_gamestats.
 *
 * (c) Jan Lünborg
 *
 * @license MIT
 */

namespace Janborg\H4aGamestats\Tests\Controller\ContentElement;

use Contao\CalendarEventsModel;
use Contao\ContentModel;
use Contao\CoreBundle\Cache\EntityCacheTags;
use Contao\CoreBundle\Framework\Adapter;
use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\CoreBundle\Routing\ScopeMatcher;
use Contao\CoreBundle\Twig\FragmentTemplate;
use Janborg\H4aGamestats\Controller\ContentElement\H4aGameScoreElement;
use Janborg\H4aGamestats\Controller\ContentElement\H4aTimelineElement;
use Janborg\H4aGamestats\H4aEventGamestats;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * A content element may reference an event that has been deleted since.
 */
class MissingEventTest extends TestCase
{
    /**
     * @return iterable<string, array{class-string}>
     */
    public static function elementProvider(): iterable
    {
        yield 'game score' => [H4aGameScoreElement::class];
        yield 'timeline' => [H4aTimelineElement::class];
    }

    /**
     * @param class-string<H4aGameScoreElement|H4aTimelineElement> $class
     */
    #[DataProvider('elementProvider')]
    public function testReturnsEmptyResponseIfEventDoesNotExist(string $class): void
    {
        $adapter = new class(CalendarEventsModel::class) extends Adapter {
            /**
             * @param array<mixed> $arguments
             */
            public function __call(string $name, array $arguments): mixed
            {
                return null; // findById() of a deleted event
            }
        };

        $framework = $this->createStub(ContaoFramework::class);
        $framework
            ->method('getAdapter')
            ->willReturn($adapter)
        ;

        $scopeMatcher = $this->createStub(ScopeMatcher::class);
        $scopeMatcher
            ->method('isBackendRequest')
            ->willReturn(false)
        ;

        $gamestats = $this->createMock(H4aEventGamestats::class);
        $gamestats
            ->expects($this->never())
            ->method($this->anything())
        ;

        $model = $this->createStub(ContentModel::class);
        $model
            ->method('__get')
            ->willReturn('1113')
        ;

        $controller = new $class($gamestats, $scopeMatcher, $this->createStub(EntityCacheTags::class), $framework);

        $response = $controller->getResponse(new FragmentTemplate('ce_test', static fn () => new Response()), $model, new Request());

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('', $response->getContent());
    }
}
