<?php
require_once __DIR__ . '/../repositories/payment-methods-repository.php';
require_once __DIR__ . '/../repositories/payments-repository.php';
require_once __DIR__ . '/../repositories/reservation-games-repository.php';
require_once __DIR__ . '/../repositories/reservations-repository.php';

$reservationId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$userId = (int) $_SESSION['user_id'];
$reservation = ReservationsRepository::findForPayment($connection, $reservationId, $userId);

if (!$reservation) {
    die("Reservasi tidak ditemukan");
}

$games = ReservationGamesRepository::getForReservation($connection, $reservationId);
$paymentMethods = [];
foreach (PaymentMethodsRepository::getAll($connection) as $paymentMethod) {
    $paymentMethods[$paymentMethod['id']] = $paymentMethod;
}

$paymentMethodGroups = [
    'E-Wallet' => [1, 3],
    'Transfer Bank' => [5, 6, 7],
    'Gerai & Bayar di Tempat' => [9],
];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethodId = (int) ($_POST['payment_method_id'] ?? 0);

    if (!isset($paymentMethods[$paymentMethodId])) {
        $error = "Pilih metode pembayaran";
    } else {
        try {
            PaymentsRepository::create($connection, $reservationId, $paymentMethodId, (int) $reservation['total']);
            header("Location: payment-success.php?id=$reservationId");
            exit;
        } catch (mysqli_sql_exception $exception) {
            error_log($exception->getMessage());
            $error = "Gagal menyimpan pembayaran. Silakan coba lagi.";
        }
    }
}
