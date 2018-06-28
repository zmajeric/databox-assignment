<?php

namespace App\Http\Controllers;

use Google;
use Databox\Client;
use Google\Auth\HttpHandler\Guzzle6HttpHandler;
use Illuminate\Http\Request;

define('CREDENTIALS_PATH', '~/php-yt-oauth2.json');
class MainController extends Controller {
    public function __construct() {

    }

    public function index() {
        return json_encode('{test:"succes"}');
    }


    public static function Send2Databox($metric, $data) {

        $c = new Client('jy7ctq9mbemjcqe7a1ybxd');

        $ok = $c->push($metric, $data);
        if ($ok) {
            echo 'sent to \'' . $metric . '\':' . $data;
        }
    }

    public static function GetServiceData() {
        $client = new \Google_Client();
        $client->setAuthConfig(base_path('') . '\google_credentials.json');
        $client->setScopes(\Google_Service_YouTube::YOUTUBE);
        $client->setAccessType('offline');
        $client->setIncludeGrantedScopes(true);
        $redirect = filter_var('http://localhost/api/redirect', FILTER_SANITIZE_URL);
        $client->setRedirectUri($redirect);

        $youtubeReporting = new \Google_Service_YouTube($client);
        if ($client->fetchAccessTokenWithAssertion()) {
            // This code executes if the user enters a name in the form
            // and submits the form. Otherwise, the page displays the form above.

            try {
                $reportingJobs = $youtubeReporting->channels->listChannels(
                    'snippet,contentDetails,statistics',
                    array('id' => 'UC7_gcs09iThXybpVgjHZ_7g'));



            } catch (Google_Service_Exception $e) {
                return $e->getMessage();
            } catch (Google_Exception $e) {
                return $e->getMessage();
            }
            echo $reportingJobs->getItems()[0]->getSnippet()->getTitle();
            return $reportingJobs->getItems()[0]->getSnippet()->getTitle();

        }

    }

    static function expandHomeDirectory($path) {
        $homeDirectory = getenv('HOME');
        if (empty($homeDirectory)) {
            $homeDirectory = getenv("HOMEDRIVE") . getenv("HOMEPATH");
        }
        return str_replace('~', realpath($homeDirectory), $path);
    }

}
