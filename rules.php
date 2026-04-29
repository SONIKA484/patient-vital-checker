<?php
function checkTemperature($data) {
    $value = $data['value'];
    if ($value > 99) {
        $status = "HIGH";
        $msg = "Fever detected";
    } elseif ($value < 95) {
        $status = "LOW";
        $msg = "Body temperature low";
    } else {
        $status = "NORMAL";
        $msg = "Temperature is stable";
    }
    return ["status" => $status, "message" => $msg];
}

function checkPulse($data) {
    $value = $data['value'];
    if ($value > 100) {
        $status = "HIGH";
        $msg = "Pulse rate high";
    } elseif ($value < 60) {
        $status = "LOW";
        $msg = "Pulse rate low";
    } else {
        $status = "NORMAL";
        $msg = "Pulse is steady";
    }
    return ["status" => $status, "message" => $msg];
}

function checkBloodPressure($data) {
    if ($data['value'] == "120/80") {
        $status = "NORMAL";
        $msg = "BP is perfect";
    } else {
        $status = "ALERT";
        $msg = "Requires clinical review";
    }
    return ["status" => $status, "message" => $msg];
}