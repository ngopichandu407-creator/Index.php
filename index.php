<?php
date_default_timezone_set("UTC");

$year = date("Y");
$month = str_pad(date("m"), 2, "0", STR_PAD_LEFT);
$day = str_pad(date("d"), 2, "0", STR_PAD_LEFT);
$hour = str_pad(date("H"), 2, "0", STR_PAD_LEFT);
$minute = str_pad(date("i"), 2, "0", STR_PAD_LEFT);

$currentPeriod = $year.$month.$day.$hour.$minute;

$file = "data.json";

if(!file_exists($file)){
    file_put_contents($file, json_encode([]));
}

$data = json_decode(file_get_contents($file), true);

if(!isset($data[$currentPeriod])){
    $value = rand(0,9);
    $type = ($value >= 5) ? "BIGG" : "SMALL";

    $data[$currentPeriod] = [
        "type" => $type,
        "value" => $value
    ];

    file_put_contents($file, json_encode($data));
}

$result = $data[$currentPeriod];
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KOH AI</title>
</head>
<body style="margin:0;background:black;color:white;text-align:center;font-family:sans-serif;">

<h2>KOH AI PANEL</h2>

<p>PERIOD: <?php echo $currentPeriod; ?></p>
<p id="timer">TIMER: --</p>

<button onclick="showResult()">CHANGE</button>

<h1 id="result"></h1>

<script>
const resultData = {
  type: "<?php echo $result['type']; ?>",
  value: "<?php echo $result['value']; ?>"
};

function showResult(){
  document.getElementById("result").innerText = resultData.type + " " + resultData.value;
}

setInterval(()=>{
  let sec = new Date().getUTCSeconds();
  document.getElementById("timer").innerText = "TIMER: " + (60-sec);
},1000);
</script>

</body>
</html>
