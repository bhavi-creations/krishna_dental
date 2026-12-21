<?php
require_once __DIR__ . '/clinic_hours.php';
date_default_timezone_set(CLINIC_TIMEZONE);
include './db.connection/db_connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /* ======================
       GET & CLEAN INPUT
       ====================== */
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date  = trim($_POST['appointment_date'] ?? '');
    $slot  = trim($_POST['time_slot'] ?? '');
    $msg   = trim($_POST['message'] ?? '');

    $day = date('l', strtotime($date));

    /* ======================
       OPENING HOURS CHECK
       Mon-Sat 10 AM - 9 PM, Sun 10 AM - 1 PM (Asia/Kolkata).
       The slot must be one of the one-hour slots for that day, so a visit
       that starts before closing but ends after it is rejected too.
       ====================== */
    $daySlots = clinic_slots_for_date($date);
    if (!isset($daySlots[$slot])) {
        echo "<script>
            alert('Please choose a time within our opening hours: Monday to Saturday 10:00 AM - 9:00 PM, Sunday 10:00 AM - 1:00 PM.');
            window.location='appointment.php';
        </script>";
        exit;
    }
    $slotStartHour = $daySlots[$slot];

    if (clinic_slot_in_past($date, $slotStartHour)) {
        echo "<script>
            alert('This time slot has already passed. Please choose another time.');
            window.location='appointment.php';
        </script>";
        exit;
    }

    /* ======================
       HOLIDAY CHECK
       ====================== */
    try {
    $stmt = $conn->prepare(
        "SELECT holiday_type, reason
         FROM holidays
         WHERE holiday_date=?"
    );
    if (!$stmt) throw new RuntimeException($conn->error);
    $stmt->bind_param("s", $date);
    if (!$stmt->execute()) throw new RuntimeException($stmt->error);
    $h = $stmt->get_result();

    if ($h->num_rows > 0) {
        $row  = $h->fetch_assoc();
        $type = $row['holiday_type'];

        if (clinic_slot_blocked_by_holiday($slotStartHour, $type)) {
            echo "<script>
                alert('".addslashes($row['reason'])."');
                window.location='appointment.php';
            </script>";
            exit;
        }
    }

    /* ======================
       SLOT LIMIT CHECK
       ====================== */
    $stmt = $conn->prepare(
        "SELECT COUNT(*) AS total 
         FROM appointments 
         WHERE appointment_date=? AND time_slot=?"
    );
    if (!$stmt) throw new RuntimeException($conn->error);
    $stmt->bind_param("ss", $date, $slot);
    if (!$stmt->execute()) throw new RuntimeException($stmt->error);
    $count = $stmt->get_result()->fetch_assoc();

    if ($count['total'] >= clinic_slot_capacity()) {
        echo "<script>
            alert('This time slot is FULL');
            window.location='appointment.php';
        </script>";
        exit;
    }

    /* ======================
       INSERT APPOINTMENT
       ====================== */
    $stmt = $conn->prepare(
        "INSERT INTO appointments 
        (name, email, phone, appointment_date, time_slot, message)
        VALUES (?, ?, ?, ?, ?, ?)"
    );
    if (!$stmt) throw new RuntimeException($conn->error);
    $stmt->bind_param("ssssss", $name, $email, $phone, $date, $slot, $msg);
    if (!$stmt->execute()) throw new RuntimeException($stmt->error);
    $stmt->close();
    } catch (Throwable $e) {
        error_log('Appointment database error: ' . $e->getMessage());
        http_response_code(503);
        echo '<p>Unable to save your appointment right now. Please try again later.</p>';
        exit;
    }

    /* ======================
       MAIL TO DOCTOR ONLY
       ====================== */
    $mailDoctor = new PHPMailer(true);

    try {
        $mailDoctor->isSMTP();
        $mailDoctor->Host       = 'smtp.gmail.com';
        $mailDoctor->SMTPAuth   = true;
        $mailDoctor->Username   = 'krishnadentalcureclinic@gmail.com';
        $mailDoctor->Password   = 'tegzynegjhskkwwp';
        $mailDoctor->SMTPSecure = 'tls';
        $mailDoctor->Port       = 587;

        $mailDoctor->setFrom(
            'krishnadentalcureclinic@gmail.com',
            'Clinic Appointment System'
        );
        $mailDoctor->addAddress('krishnadentalcureclinic@gmail.com');

        $mailDoctor->isHTML(true);
        $mailDoctor->Subject = 'New Appointment Booked';

        $mailDoctor->Body = "
            <h2>New Appointment Details</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Date:</strong> $date ($day)</p>
            <p><strong>Time Slot:</strong> $slot</p>
            <p><strong>Message:</strong> $msg</p>
        ";

        $mailDoctor->send();

    } catch (Exception $e) {
        echo 'Doctor Mail Error: ' . $mailDoctor->ErrorInfo;
        exit;
    }

    /* ======================
       MAIL TO PATIENT ONLY
       ====================== */
    $mailPatient = new PHPMailer(true);

    try {
        $mailPatient->isSMTP();
        $mailPatient->Host       = 'smtp.gmail.com';
        $mailPatient->SMTPAuth   = true;
        $mailPatient->Username   = 'krishnadentalcureclinic@gmail.com';
        $mailPatient->Password   = 'tegzynegjhskkwwp';
        $mailPatient->SMTPSecure = 'tls';
        $mailPatient->Port       = 587;

        $mailPatient->setFrom(
            'krishnadentalcureclinic@gmail.com',
            'Krishna Dental Specialities'
        );
        $mailPatient->addAddress($email);

        $mailPatient->isHTML(true);
        $mailPatient->Subject = 'Appointment Confirmation';

        $mailPatient->Body = "
            <h2>Appointment Confirmed ✅</h2>
            <p>Dear <strong>$name</strong>,</p>
            <p>Your appointment has been successfully booked.</p>
            <table cellpadding='6' border='0'>
                <tr><td><strong>Date</strong></td><td>$date ($day)</td></tr>
                <tr><td><strong>Time</strong></td><td>$slot</td></tr>
                <tr><td><strong>Phone</strong></td><td>$phone</td></tr>
            </table>
            <p>Thank you for choosing<br>
            <b>Krishna Dental Specialities</b>.</p>
        ";

        $mailPatient->send();

        echo "<script>
            window.location='thankyou.php';
        </script>";

    } catch (Exception $e) {
        echo 'Patient Mail Error: ' . $mailPatient->ErrorInfo;
    }
}
?>
