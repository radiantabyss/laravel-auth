<?php
namespace RA\Auth\Domains\Team\Commands;

use Illuminate\Console\Command;
use RA\Auth\Services\ClassName;

class PruneInvitesCommand extends Command
{
    protected $signature = 'ra-auth:prune-invites';
    protected $description = 'Prunes team invites.';

    public function handle() {
        ClassName::Model('TeamInvite')::where('expires_at', '<', date('Y-m-d H:i:s'))->delete();
    }
}
