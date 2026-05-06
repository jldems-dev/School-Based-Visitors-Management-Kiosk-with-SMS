<?php
$ch = curl_init();
$parameters = array(
    'apikey' => '7483a90f7bb91432f37d3d2c33463d20',
    'number' => $number,
    'message' => $message,
    'sendername' => 'sbmvksystem'
);
curl_setopt( $ch, CURLOPT_URL,'https://semaphore.co/api/v4/messages' );
curl_setopt( $ch, CURLOPT_POST, 1 );

curl_setopt( $ch, CURLOPT_POSTFIELDS, http_build_query( $parameters ) );

curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
$output = curl_exec( $ch );
curl_close ($ch);
?>