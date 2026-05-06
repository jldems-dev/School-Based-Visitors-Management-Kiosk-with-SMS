<?php
require __DIR__ . '/vendor/autoload.php';

use Twilio\Rest\Client;

$sid = 'ACXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXXX';
$token = 'your_auth_token';
$client = new Client($sid, $token);

$client->messages->create(
  '+639810050317',
  [
      'from' => '+15017250604',
      'body' => 'Hey Jenny! Good luck on the bar exam!'
  ]
  );
?>