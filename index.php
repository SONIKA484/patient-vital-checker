<?php
include 'vitals.php';
include 'rules.php';
include 'validate.php';
include 'scanner.php';

echo "<h2>Patient Vital Report</h2>";

foreach ($patientVitals as $patient) {
    $ruleToUse = "";

    if ($patient['type'] == "Temperature") {
        $ruleToUse = 'checkTemperature';
    } elseif ($patient['type'] == "Pulse") {
        $ruleToUse = 'checkPulse';
    } elseif ($patient['type'] == "BP") {
        $ruleToUse = 'checkBloodPressure';
    }

    $result = validateVital($patient, $ruleToUse);

    echo "Patient: " . $patient['name'] . "<br>";
    echo "Vital: " . $patient['type'] . "<br>";
    echo "Value: " . $patient['value'] . "<br>";
    echo "Status: " . $result['status'] . "<br>";
    echo "Message: " . $result['message'] . "<br>";
    echo "----------------------<br>";
}

echo "<h3>Project Structure:</h3>";
scanFolder(__DIR__);
?>