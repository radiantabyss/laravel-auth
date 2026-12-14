<?php
namespace RA\Auth\Domains\User\Commands;

use Illuminate\Console\Command;
use RA\Auth\Services\ClassName;

class PruneCodesCommand extends Command
{
    protected $signature = 'ra-auth:prune-codes';
    protected $description = 'Prunes user codes and invites.';

    public function handle() {
        ClassName::Model('UserCode')::where('expires_at', '<', date('Y-m-d H:i:s'))->delete();
    }
}
