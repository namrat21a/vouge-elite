<?php
require __DIR__ . '/includes/bootstrap.php';

if (!$isLoggedIn) {
    setFlash('Please sign in to manage your bookings.', 'error');
    redirectTo('login');
}

$bookingId = (int) ($_GET['booking_id'] ?? -1);
$booking = $bookingId > 0 ? findBookingByIdForUser((int) $currentUser['id'], $bookingId) : null;
if ($booking === null) {
    setFlash('Booking not found.', 'error');
    redirectTo('profile');
}

$bookingName = $booking['destination'] ?? 'Trip';
$bookingImage = $destinationImageMap[$bookingName] ?? 'https://placehold.co/600x400/e8eefc/1a2744?text=Booking';
$travelerCount = (string) ($booking['travelers'] ?? '1');
$travelerText = $travelerCount === '1' ? '1 Member' : $travelerCount . ' Members';
$bookingStatus = $booking['status'] ?? 'Confirmed';
$isCancelled = $bookingStatus === 'Cancelled';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cancel Booking</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="confirmation-shell cancellation-shell">
    <div class="confirmation-card cancellation-card">
      <div class="success-pill cancellation-pill"><?= $isCancelled ? 'Already Cancelled' : 'Cancellation Page' ?></div>
      <h1><?= $isCancelled ? 'This booking has already been cancelled' : 'Cancel your booking' ?></h1>
      <p><?= $isCancelled ? 'You can return to your profile to review the booking status.' : 'Please review your booking details before confirming cancellation.' ?></p>
      <div class="booking-summary">
        <div class="summary-item"><strong>Booking</strong><?= htmlspecialchars($bookingName, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Type</strong><?= htmlspecialchars(($booking['booking_type'] ?? 'destination') === 'package' ? 'Package' : 'Destination', ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Members</strong><?= htmlspecialchars($travelerText, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Travel Date</strong><?= htmlspecialchars($booking['travel_date'] ?? 'Not set', ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Cost</strong><?= htmlspecialchars($booking['price'] ?? 'Not set', ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Duration</strong><?= htmlspecialchars($booking['duration'] ?? 'Not set', ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Status</strong><?= htmlspecialchars($bookingStatus, ENT_QUOTES, 'UTF-8') ?></div>
        <div class="summary-item"><strong>Booked On</strong><?= htmlspecialchars($booking['created_at'] ?? 'Not set', ENT_QUOTES, 'UTF-8') ?></div>
      </div>
      <div class="cancellation-image-wrap">
        <img src="<?= htmlspecialchars($bookingImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($bookingName, ENT_QUOTES, 'UTF-8') ?>" class="modal-img cancellation-image" onerror="this.src='https://placehold.co/600x400/e8eefc/1a2744?text=Booking';">
      </div>
      <div class="confirmation-actions">
        <a class="btn btn-outline" href="index.php?page=profile">Back to Profile</a>
        <?php if (!$isCancelled): ?>
          <form method="post" style="margin:0;display:flex;">
            <input type="hidden" name="action" value="cancel_booking">
            <input type="hidden" name="booking_id" value="<?= (int) $bookingId ?>">
            <button type="submit" class="btn btn-primary cancellation-btn">Confirm Cancellation</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>
