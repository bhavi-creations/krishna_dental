<?php
// Returns the bookable one-hour slots for a date as JSON.
// Mon-Sat 10:00 AM - 9:00 PM, Sunday 10:00 AM - 1:00 PM (Asia/Kolkata). See clinic_hours.php.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Hide small warnings so they never break the JSON response.
error_reporting(0);

require_once __DIR__ . '/clinic_hours.php';
include './db.connection/db_connection.php';

date_default_timezone_set(CLINIC_TIMEZONE);

$date = isset($_GET['date']) ? trim((string) $_GET['date']) : '';

$response = [
    'isHoliday' => false,
    'type' => '',
    'reason' => '',
    'slots' => []
];

if ($date === '' || clinic_opening_hours($date) === null) {
    echo json_encode($response);
    exit;
}

// Holiday for this date
$holiday = null;
$stmt = $conn->prepare("SELECT holiday_type, reason FROM holidays WHERE holiday_date = ?");
if ($stmt) {
    $stmt->bind_param("s", $date);
    if ($stmt->execute()) {
        $holiday = $stmt->get_result()->fetch_assoc() ?: null;
    }
    $stmt->close();
}

if ($holiday) {
    $response['isHoliday'] = true;
    $response['type'] = $holiday['holiday_type'];
    $response['reason'] = $holiday['reason'];
}

$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE appointment_date = ? AND time_slot = ?");

foreach (clinic_slots_for_date($date) as $slot => $startHour) {

    // Skip slots closed by a holiday, and slots that have already started today.
    if (clinic_slot_blocked_by_holiday($startHour, $holiday['holiday_type'] ?? null)) {
        continue;
    }
    if (clinic_slot_in_past($date, $startHour)) {
        continue;
    }

    // How many bookings this slot already has
    $total_booked = 0;
    if ($countStmt) {
        $countStmt->bind_param("ss", $date, $slot);
        if ($countStmt->execute()) {
            $total_booked = (int) ($countStmt->get_result()->fetch_assoc()['total'] ?? 0);
        }
    }

    $response['slots'][] = [
        'time' => $slot,
        'available' => max(0, clinic_slot_capacity() - $total_booked)
    ];
}

echo json_encode($response);
exit;
