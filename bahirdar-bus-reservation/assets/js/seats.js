document.addEventListener('DOMContentLoaded', function () {
    var seatForm = document.querySelector('.seat-card');
    if (!seatForm) return;
    seatForm.addEventListener('change', function (event) {
        if (event.target.matches('input[name="seat_number"]')) {
            seatForm.querySelectorAll('.seat').forEach(function (seat) {
                seat.classList.toggle('seat-selected', seat.querySelector('input').checked);
            });
        }
    });
});
