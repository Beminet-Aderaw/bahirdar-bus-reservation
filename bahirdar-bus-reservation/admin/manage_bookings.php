<?php
if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}
$pageTitle = 'Manage bookings';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $cancel = $pdo->prepare('UPDATE reservations SET status = "cancelled" WHERE id = ? AND status IN ("pending", "confirmed")');
    $cancel->execute([(int) ($_POST['reservation_id'] ?? 0)]);
    flash($cancel->rowCount() === 1 ? 'success' : 'error', $cancel->rowCount() === 1 ? 'Reservation cancelled.' : 'Reservation could not be cancelled.');
    redirect('index.php?page=admin/manage_bookings');
}
$bookings = $pdo->query(
    'SELECT r.id, r.booking_code, r.travel_date, r.seat_number, r.amount, r.status, r.created_at,
            u.name AS passenger, u.email, t.departure_time, rt.origin, rt.destination
     FROM reservations r JOIN users u ON u.id = r.user_id
     JOIN trips t ON t.id = r.trip_id JOIN routes rt ON rt.id = t.route_id
     ORDER BY r.created_at DESC LIMIT 300'
)->fetchAll();
?>
<section class="page-heading">
    <p class="eyebrow">ADMINISTRATION</p>
    <h1>Manage bookings</h1>
    <p>Latest 300 reservations.</p>
</section>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Code / Passenger</th>
                <th>Journey</th>
                <th>Date / Seat</th>
                <th>Amount</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?><tr>
                    <td><strong><?= e($booking['booking_code']) ?></strong><br><?= e($booking['passenger']) ?><br><span class="muted"><?= e($booking['email']) ?></span></td>
                    <td><?= e($booking['origin'] . ' → ' . $booking['destination']) ?></td>
                    <td><?= e($booking['travel_date']) ?> / <?= (int) $booking['seat_number'] ?></td>
                    <td><?= e(format_money($booking['amount'])) ?></td>
                    <td><span class="status status-<?= e($booking['status']) ?>"><?= e(ucfirst($booking['status'])) ?></span></td>
                    <td><?php if (in_array($booking['status'], ['pending', 'confirmed'], true)): ?><form method="post" data-confirm="Cancel this booking?"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="reservation_id" value="<?= (int) $booking['id'] ?>"><button class="button button-small button-danger" type="submit">Cancel</button></form><?php endif; ?></td>
                </tr><?php endforeach; ?>
        </tbody>
    </table>
</div>