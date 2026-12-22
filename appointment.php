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
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter your name">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="example@email.com">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>Contact Number</label>
                        <input type="text" name="phone" class="form-control" required placeholder="+91 XXXXX XXXXX">
                    </div>

                    <div class="col-md-6 mb-4">
                        <label>Preferred date</label>
                        <input type="date" id="appointment_date" name="appointment_date" min="<?= date('Y-m-d') ?>" class="form-control" required>
                    </div>

                    <div id="slotContainer" class="col-md-12 mb-4">
                        <label>Available time slots</label>
                        <select id="time_slot" name="time_slot" class="form-control" required>
                            <option value="">Select a date first</option>
                        </select>
                        <p class="small mt-2">No suitable time? Try another date or
                            <a href="tel:+919246658770">call the clinic</a> for help.</p>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label>Message (Optional)</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="For example, a check-up or a follow-up visit"></textarea>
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
document.getElementById('appointment_date').addEventListener('change', function() {
    const date = this.value;
    const slotSelect = document.getElementById('time_slot');
    
    if (!date) return;
    
    slotSelect.innerHTML = '<option>Loading...</option>';

    fetch('get_slots.php?date=' + date + '&t=' + new Date().getTime())
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            if (data.isHoliday && data.type === 'fullday') {
                alert("Holiday: " + data.reason);
                slotSelect.innerHTML = '<option value="">No Slots Available</option>';
                return;
            }

            if (data.isHoliday) {
                alert("Note: " + data.reason);
            }

            let html = '<option value="">Choose an available time</option>';

            if (data.slots && Array.isArray(data.slots)) {
                if (data.slots.length === 0) {
                    html = '<option value="">No Slots Available for this day</option>';
                } else {
                    data.slots.forEach(s => {
                        let dis = s.available <= 0 ? 'disabled' : '';
                        let text = s.available <= 0 ?
                            `${s.time} (FULL)` :
                            `${s.time} (${s.available} Slots Available)`;

                        html += `<option ${dis} value="${s.time}">${text}</option>`;
                    });
                }
            } else {
                html = '<option value="">Error: Invalid slots format from server</option>';
            }

            slotSelect.innerHTML = html;
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            slotSelect.innerHTML = '<option value="">Error loading slots</option>';
        });
});
</script>

<?php include 'footer.php'; ?>
