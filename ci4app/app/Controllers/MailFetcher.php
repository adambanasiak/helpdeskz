<?php
namespace App\Controllers;

class MailFetcher extends BaseController
{
    public function imap()
    {
        $mailFetcherLib = new \App\Libraries\MailFetcher();
        return $mailFetcherLib->parse_imap();
    }

    public function pipe()
    {
        $mailFetcherLib = new \App\Libraries\MailFetcher();
        return $mailFetcherLib->parse_pipe();
    }
}
