<?php
/**
 * Clinic opening hours and appointment slots (single source of truth).
 *
 * Monday to Saturday: 10:00 a.m. to 9:00 p.m.
 * Sunday:             10:00 a.m. to 1:00 p.m.
 * All times are in the Asia/Kolkata time zone.
 *
 * get_slots.php (slot list) and save_appointment.php (server-side check)
 * both use these functions, so the two can never disagree.
 */

if (!defined('CLINIC_TIMEZONE')) {
    define('CLINIC_TIMEZONE', 'Asia/Kolkata');
}

/** Opening and closing hour (24h) for a Y-m-d date, or null when closed. */
function clinic_opening_hours(string $date): ?array
{
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $date, new DateTimeZone(CLINIC_TIMEZONE));
    if (!$d || $d->format('Y-m-d') !== $date) {
        return null;
    }

    // 7 = Sunday (ISO-8601)
    if ($d->format('N') === '7') {
        return ['open' => 10, 'close' => 13];
    }

    return ['open' => 10, 'close' => 21];
}

/** Label for a one-hour slot, e.g. "10:00 AM - 11:00 AM" (same format already stored in the database). */
function clinic_slot_label(int $startHour): string
{
    $fmt = static function (int $h): string {
        $suffix = $h >= 12 ? 'PM' : 'AM';
        $h12 = $h % 12;
        if ($h12 === 0) {
            $h12 = 12;
        }
        return sprintf('%02d:00 %s', $h12, $suffix);
    };

    return $fmt($startHour) . ' - ' . $fmt($startHour + 1);
}

/**
 * One-hour slots for a date: [label => start hour].
 * Every slot starts at or after opening time and ends at or before closing time.
 */
function clinic_slots_for_date(string $date): array
{
    $hours = clinic_opening_hours($date);
    if ($hours === null) {
        return [];
    }

    $slots = [];
    for ($h = $hours['open']; $h + 1 <= $hours['close']; $h++) {
        $slots[clinic_slot_label($h)] = $h;
    }

    return $slots;
}

/** Whether a slot falls in the part of the day a holiday closes (morning = before 1 p.m.). */
function clinic_slot_blocked_by_holiday(int $startHour, ?string $holidayType): bool
{
    if ($holidayType === null || $holidayType === '') {
        return false;
    }
    if ($holidayType === 'fullday') {
        return true;
    }
    if ($holidayType === 'morning') {
        return $startHour < 13;
    }
    if ($holidayType === 'afternoon') {
        return $startHour >= 13;
    }

    return false;
}

/** Whether the slot has already started (today, Asia/Kolkata) or the date is in the past. */
function clinic_slot_in_past(string $date, int $startHour): bool
{
    $tz = new DateTimeZone(CLINIC_TIMEZONE);
    $now = new DateTimeImmutable('now', $tz);
    $start = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $tz);
    if (!$start) {
        return true;
    }

    return $start->setTime($startHour, 0) <= $now;
}

/** Maximum bookings per slot. */
function clinic_slot_capacity(): int
{
    return 3;
}
