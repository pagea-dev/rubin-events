<?php

declare(strict_types=1);

namespace PageaDev\RubinEvents\Widget;

use PageaDev\RubinEvents\Domain\Repository\EventRepository;
use TYPO3\CMS\Dashboard\Widgets\ButtonProviderInterface;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Backend\View\BackendViewFactory;
use TYPO3\CMS\Dashboard\Widgets\RequestAwareWidgetInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetConfigurationInterface;
use TYPO3\CMS\Dashboard\Widgets\WidgetInterface;
use TYPO3\CMS\Extbase\Persistence\QueryInterface;

final class EventListWidget implements WidgetInterface, RequestAwareWidgetInterface
{
    private ServerRequestInterface $request;

    public function __construct(
        private readonly WidgetConfigurationInterface $configuration,
        private readonly EventRepository $eventRepository,
        private readonly BackendViewFactory $backendViewFactory,
        private readonly ButtonProviderInterface $buttonProvider,
        private readonly array $options = []
    ) {}

    /**
     * Renders the widget content via Fluid template
     */
    public function renderWidgetContent(): string
    {
        $query = $this->eventRepository->createQuery();
        $query->getQuerySettings()->setRespectStoragePage(false);
        $query->setOrderings(['eventStart' => QueryInterface::ORDER_ASCENDING]);

        $now    = new \DateTime();
        $past   = [];
        $future = [];

        foreach ($query->execute() as $event) {
            if ($event->getEventStart() && $event->getEventStart() < $now) {
                $past[] = $event;
            } else {
                $future[] = $event;
            }
        }

        // keep only last 3 past events (closest to now)
        $past = array_slice($past, -3);

        // find next upcoming event for bold marking
        $nextEvent = $future[0] ?? null;

        $view = $this->backendViewFactory->create($this->request, ['typo3/cms-dashboard', 'pagea-dev/rubin-events']);

        // The v12 widget layout prints the title from it
        $view->assign('configuration', $this->configuration);
        $view->assign('button', $this->buttonProvider);
        $view->assign('events', array_merge($past, $future));
        $view->assign('nextEvent', $nextEvent);

        return $view->render('Widget/EventList');
    }

    public function setRequest(ServerRequestInterface $request): void
    {
        $this->request = $request;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getConfiguration(): WidgetConfigurationInterface
    {
        return $this->configuration;
    }
}