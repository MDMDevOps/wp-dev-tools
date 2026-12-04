<?php

declare(strict_types=1);

namespace Mwf\WpDevTools;

use Composer\Composer;
use Composer\EventDispatcher\EventSubscriberInterface;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;
use Composer\Script\Event;
use Composer\Script\ScriptEvents;
use RuntimeException;

final class BootstrapPlugin implements PluginInterface, EventSubscriberInterface
{
    private IOInterface $io;

    public function activate(Composer $composer, IOInterface $io): void
    {
        $this->io = $io;
    }

    public function deactivate(Composer $composer, IOInterface $io): void
    {
    }

    public function uninstall(Composer $composer, IOInterface $io): void
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ScriptEvents::POST_INSTALL_CMD => 'bootstrap',
            ScriptEvents::POST_UPDATE_CMD => 'bootstrap',
        ];
    }

    public function bootstrap(Event $event): void
    {
        $extra = $event->getComposer()->getPackage()->getExtra();
        if (!$event->isDevMode() || ($extra['mwf-wp-bootstrap'] ?? false) !== true) {
            return;
        }

        $command = escapeshellarg(dirname(__DIR__) . '/bin/wp-dev-tools') . ' bootstrap';
        if (!$this->io->isInteractive()) {
            $command .= ' --no-interaction';
        }

        passthru($command, $status);
        if ($status !== 0) {
            throw new RuntimeException('Local WordPress bootstrap failed.', $status);
        }
    }
}
