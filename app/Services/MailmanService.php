<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use \Exception;
use \Session;

class MailmanService
{

    private String $baseURL;

    public function __construct()
    {
        $this->baseURL = env('MAILMAN_URL');
    }

    /**
     * Fetch the information of all mailLists, excluding members
     *
     * @throws ConnectionException
     */
    public function fetchAllMailLists()
    {
//        $response = $this->get($this->baseURL . '/lists');
        $response = Http::withBasicAuth(env('MAILMAN_USERNAME'), env('MAILMAN_PASSWORD'))->get($this->baseURL . '/lists');
        $responseBody = json_decode($response->getBody()->getContents());

        $mailLists = array();

        if (property_exists($responseBody, 'entries')) {
            foreach ($responseBody->entries as $list) {
    //            $mailLists[] = $this->processMailListResponse($list);
                array_push($mailLists, $this->processMailListResponse($list));
            }
        }

        return $mailLists;
    }

    /**
     * Fetch the information of a single mailList, including its members
     *
     * @throws ConnectionException
     */
    public function fetchMailList(String $mailListId)
    {
        $response = HTTP::withBasicAuth(env('MAILMAN_USERNAME'), env('MAILMAN_PASSWORD'))->get($this->baseURL . '/lists/' . $mailListId);
        $responseBody = json_decode($response->getBody()->getContents());

        $mailList = $this->processMailListResponse($responseBody);

        $response = HTTP::withBasicAuth(env('MAILMAN_USERNAME'), env('MAILMAN_PASSWORD'))->get($this->baseURL . '/lists/' . $mailListId . '/roster/member');
        $responseBody = json_decode($response->getBody()->getContents());

        $members = array();

        if (property_exists($responseBody, 'entries')) {
            foreach ($responseBody->entries as $member) {
                array_push($members, $this->processMailListMember($member));
            }
        }
        $mailList['members'] = $members;

        return $mailList;
    }


    private function processMailListResponse($response): array
    {
        return [
            'displayName' => $response->display_name,
            'listId' => $response->list_id,
            'listName' => $response->list_name,
            'memberCount' => $response->member_count,
            'description' => $response->description,
            'emailAddress' => $response->fqdn_listname,
        ];
    }

    private function processMailListMember($response): array
    {
        return [
            'displayName' => $response->display_name,
            'email' =>  $response->email,
            'memberId' => $response->member_id,
        ];
    }

    public function deleteMailList(String $mailListId)
    {
        try {
            HTTP::withBasicAuth(env('MAILMAN_USERNAME'), env('MAILMAN_PASSWORD'))->delete($this->baseURL . '/lists/' . $mailListId);
            Session::flash('success', 'Mail list has been deleted.');
        } catch (Exception $e) {
            if ($e->getCode() == 404) {
                if (Session::has('mailListRemovalError')) {
                    Session::flash('mailListRemovalError', Session::get('mailListRemovalError') . ", " . $mailListId);
                } else {
                    Session::flash('mailListRemovalError', "MailList not found when trying to remove " . $mailListId);
                }
            } else {
                Session::flash('error', "Got error " . $e->getCode() . " when trying to remove mailList");
            }
            \Log::error($e->getMessage());
        }
    }

    public function removeMemberFromMailList($listId, $memberEmail): void
    {
        try {
            HTTP::withBasicAuth(env('MAILMAN_USERNAME'), env('MAILMAN_PASSWORD'))->delete($this->baseURL . '/lists/' . $listId . '/member/' . $memberEmail);
            Session::flash('success', 'Member has been removed from mail list.');
        } catch (Exception $e) {
            if ($e->getCode() == 404) {
                //check if there are other errors already and elsewise append the maillist
                if (Session::has("mailListMemberRemovalError")) {
                    Session::flash("mailListMemberRemovalError", Session::get("mailListMemberRemovalError") . ", " . $listId);
                } else {
                    Session::flash("mailListMemberRemovalError", "Member not found when trying to remove from the following maillists: ". $listId );
                }
            } else {
                Session::flash("error", "Got error " . $e->getCode() . " when trying to remove member from maillist");
            }
            \Log::error($e->getMessage());
        }
    }
}
