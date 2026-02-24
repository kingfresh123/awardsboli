<?php
$conn = new mysqli("localhost", "root", "", "music_awards");

$reference = $_GET['reference'];
$nominee = $_GET['nominee'];
$votes = $_GET['votes'];
$email = $_GET['email'];

$curl = curl_init();
curl_setopt_array($curl, array(
  CURLOPT_URL => "https://api.paystack.co/transaction/verify/".$reference,
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => [
    "Authorization: Bearer YOUR_SECRET_KEY",
    "Cache-Control: no-cache",
  ],
));

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response);

if($result->data->status == "success"){
    
    $conn->query("INSERT INTO votes (nominee_id,email,votes,reference) 
    VALUES ('$nominee','$email','$votes','$reference')");

    $conn->query("UPDATE nominees SET votes = votes + $votes WHERE id = $nominee");

    echo "<h2>Payment Successful! Votes Counted.</h2>";
}else{
    echo "<h2>Payment Failed!</h2>";
}
?>