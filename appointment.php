<?php
include './db.connection/db_connection.php';

// Slots come from get_slots.php, which uses the opening hours in clinic_hours.php.
require_once __DIR__ . '/clinic_hours.php';
date_default_timezone_set(CLINIC_TIMEZONE);

$pageTitle = 'Book a Dental Visit in Rajahmundry | Krishna Denta Cure';
$pageDescription = 'Request a dental appointment at Krishna Denta Cure in Rajahmundry. Choose a preferred date and time, enter your contact details and add an optional message.';
include 'header.php';
?>

<img src="<?= clinicAssetUrl('./assets/img/bg/appointment_1.webp') ?>" alt="" class="img-fluid">

<!-- <section class="dsdl-hero text-center" style="position: relative; height: 40vh; background-image: url('images1/about-bg.jpg'); background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center;">
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.4);"></div>
    <h2 style="position: relative; z-index: 2; color: white; font-size: 2.5rem; font-weight: bold; text-transform: uppercase;">Appointment</h2>
</section> -->

<section class="my-5 card_wrapper">
    <div class="container">
        <h1 class="text-center">Book a Dental Appointment</h1>
        <div class="text-center mb-3">
            <p>Choose a date to see available times at Krishna Denta Cure, Devi Chowk,
            Rajahmundry. For help with an appointment, call
            <a href="tel:+919246658770">+91 92466 58770</a>.</p>
            <p>Monday to Saturday, 10 a.m. to 9 p.m. | Sunday, 10 a.m. to 1 p.m.<br>
            <a href="<?= $sitePath ?>/contact.php">Get directions to the clinic</a></p>
        </div>
        <div class="row">
            <div class="col-12">
                <form id="appointmentForm" method="POST" action="save_appointment.php" class="row appointment-form mx-auto">

                    <div class="col-md-6 mb-4">
                        <label for="appt-name">Full Name</label>
                        <input type="text" id="appt-name" name="name" class="form-control" required placeholder="Enter your name">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="appt-email">Email Address</label>
                        <input type="email" id="appt-email" name="email" class="form-control" required placeholder="example@email.com">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="appt-phone">Contact Number</label>
                        <input type="text" id="appt-phone" name="phone" class="form-control" required placeholder="+91 XXXXX XXXXX">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label for="appointment_date">Preferred date</label>
                        <input type="date" id="appointment_date" name="appointment_date" min="<?= date('Y-m-d') ?>" class="form-control" required>
                    </div>

                    <div id="slotContainer" class="col-md-12 mb-4">
                        <label for="time_slot">Available time slots</label>
                        <select id="time_slot" name="time_slot" class="form-control" required>
                            <option value="">Select a date first</option>
                        </select>
                        <p class="small mt-2">No suitable time? Try another date or
                            <a href="tel:+919246658770">call the clinic</a> for help.</p>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="appt-message">Message (Optional)</label>
                        <textarea id="appt-message" name="message" class="form-control" rows="4" placeholder="For example, a check-up or a follow-up visit"></textarea>
                    </div>

                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<script>
(() => {
  const date = document.getElementById('appointment_date');
  const menu = document.getElementById('time_slot');
  let latest = 0;
  function reset(text) {
    menu.replaceChildren(new Option(text, ''));
  }
  date.addEventListener('change', async () => {
    const request = ++latest;
    const day = date.value;
    const stale = () => request !== latest || day !== date.value;
    reset(day ? 'Loading...' : 'Select a date first');
    if (!day) return;
    try {
      const url = 'get_slots.php?date=' + encodeURIComponent(day);
      const res = await fetch(url + '&t=' + Date.now(), {cache: 'no-store'});
      if (!res.ok) throw new Error();
      const data = await res.json();
      if (stale()) return;
      if (data.isHoliday && data.type === 'fullday') {
        reset('No slots available');
        if (data.reason) alert('Holiday: ' + data.reason);
        return;
      }
      if (data.isHoliday && data.reason) alert('Note: ' + data.reason);
      if (!Array.isArray(data.slots)) throw new Error();
      reset('Choose an available time');
      let available = false;
      for (const slot of data.slots) {
        if (!slot || !slot.time) continue;
        const free = Number(slot.available) > 0;
        const label = free ? slot.available + ' available' : 'FULL';
        const item = new Option(slot.time + ' (' + label + ')', slot.time);
        item.disabled = !free;
        menu.add(item);
        if (free) available = true;
      }
      if (!available) reset('No slots available for this day');
    } catch {
      if (!stale()) reset('Unable to load times. Try another date.');
    }
  });
})();
</script>

<?php include 'footer.php'; ?>
