<?php
session_start();
include("../config/db.php");

header('Content-Type: application/json');

if(!isset($_SESSION['email'])){
    echo json_encode(['success'=>false,'message'=>'Not logged in']);
    exit();
}

if(!isset($_GET['id'])){
    echo json_encode(['success'=>false,'message'=>'No report ID']);
    exit();
}

$id = intval($_GET['id']);

// Fetch report
$res = mysqli_query($conn, "SELECT * FROM disasters WHERE id=$id");
$report = mysqli_fetch_assoc($res);

if(!$report){
    echo json_encode(['success'=>false,'message'=>'Report not found']);
    exit();
}

// Prepare text
$reportText = $report['title'] . ". " . $report['type'] . ". " . $report['location'];
if(!empty($report['image'])){
    $reportText .= ". Image file: " . $report['image'];
}

// ---------------- AI VERIFICATION ----------------
$apiKey = "YOUR_OPENAI_API_KEY";

$data = [
    "model" => "gpt-3.5-turbo",
    "messages" => [
        ["role" => "system", "content" => "You are an assistant that checks the authenticity of disaster reports."],
        ["role" => "user", "content" => "Check if this disaster report is 100% authentic: $reportText. Respond with only one of these options: 'Authentic', 'Needs Review', or 'Fake'."]
    ]
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);

$response = curl_exec($ch);

if(curl_errno($ch)){
    $aiDecision = "Needs Review";
} else {
    $result = json_decode($response, true);
    $aiDecision = $result['choices'][0]['message']['content'] ?? "Needs Review";
}
curl_close($ch);

// Map AI decision to DB status
$status = "pending";
$aiDecisionLower = strtolower($aiDecision);
if(strpos($aiDecisionLower, "authentic") !== false){
    $status = "verified";
} else {
    $status = "pending";
}

// Update DB
mysqli_query($conn, "UPDATE disasters SET status='$status' WHERE id=$id");

// Return JSON
echo json_encode(['success'=>true,'status'=>$status,'aiDecision'=>$aiDecision]);
exit();
?>
