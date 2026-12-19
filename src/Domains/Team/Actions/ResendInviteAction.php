<?php
namespace RA\Auth\Domains\Team\Actions;

use Illuminate\Routing\Controller as Action;
use RA\Response;
use RA\MailSender;
use RA\Auth\Services\ClassName;

class ResendInviteAction extends Action
{
    public function run($team_id, $invite_id) {
        ClassName::Model('TeamInvite')::where('id', $invite_id)->update([
            'code' => \Str::random(30),
            'expires_at' => date('Y-m-d H:i:s', strtotime(config('ra-auth.invite_expires_in'))),
        ]);

        $invite = ClassName::Model('TeamInvite')::with('team')->find($invite_id);

        if ( !$invite ) {
            return Response::error('Invite not found.');
        }

        //send mail
        MailSender::run(ClassName::Mail('Team\InviteMail'), $invite->email, [
            'team' => $invite->team,
            'invite' => $invite,
        ]);

        return Response::success(compact('invite'));
    }
}
