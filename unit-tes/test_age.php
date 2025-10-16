<?php
// File : test_age.php
require_once "Validator.php";

// Test Case 1: umur valid
try {
    $result = validatorAge(25);
    echo "PASS: Umur 25 diterima\n";
} catch (Exception $e) {
    echo "FAIL: Umur 25 tidak diterima. Error: " . $e->getmessage() . "\n";
}

// Test Case 3: umur negatif ;
try {
    $result = validatorAge(-5);
    echo "FIL: Umur -5 seharusnya ditolak\n";
} catch (Exception $e) {
    echo "FAIL: Umur -5 ditolak. Error: " . $e->getmessage() . "\n";
}


// Test Case untuk Validasi Nama
try {
    $result = validateName("Satria Sinak");
    echo "PASS: Nama 'Satria Sinak' diterima\n";
} catch (Exception $e) {
    echo "FAIL: Nama 'Satria Sinak' ditolak. Error: " . $e->getMessage() . "\n";
}

try {
    $result = validateName("1212");
    echo "FAIL: Nama '1212' seharusnya ditolak\n";
} catch (Exception $e) {
    echo "PASS: Nama '1212' ditolak. Error: " . $e->getMessage() . "\n";
}

try {
    $result = validateName("");
    echo "PASS: Nama kosong seharusnya ditolak\n";
} catch (Exception $e) {
    echo "FAIL: Nama kosong ditolak. Error: " . $e->getMessage() . "\n";
}
?>