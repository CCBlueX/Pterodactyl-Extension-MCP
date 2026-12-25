<?php

declare(strict_types=1);

namespace PterodactylMcp\Tools\Admin;

use Pterodactyl\Models\User;
use PterodactylMcp\Panel\Admin;
use PterodactylMcp\Tools\AdminTool;
use PterodactylMcp\Tools\Arguments;
use PterodactylMcp\Tools\Kind;
use PterodactylMcp\Tools\Schema;

final class SetStartupCommand extends AdminTool
{
    public function __construct(private readonly Admin $admin) {}

    public function name(): string
    {
        return 'admin_set_startup_command';
    }

    public function title(): string
    {
        return 'Set startup command';
    }

    public function description(): string
    {
        return 'Replace the startup command of any server. Placeholders such as {{SERVER_JARFILE}} are filled with its startup variables (see get_startup). Takes effect on the next start.';
    }

    public function kind(): Kind
    {
        return Kind::Write;
    }

    public function schema(): array
    {
        return Schema::object([
            'server' => Schema::server(),
            'command' => Schema::string('The whole startup command.'),
        ], ['server', 'command']);
    }

    public function call(User $user, Arguments $arguments): array
    {
        $server = $this->server($arguments);
        $previous = $server->startup;
        $server = $this->admin->updateStartup($server, mb_trim($arguments->string('command')));

        return [
            'identifier' => $server->uuidShort,
            'name' => $server->name,
            'startup_command' => $server->startup,
            'invocation' => $server->startupCommand(),
            'previous_command' => $previous,
        ];
    }
}
