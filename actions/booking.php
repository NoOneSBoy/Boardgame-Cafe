<?php
require_once __DIR__ . '/../repositories/games-repository.php';
require_once __DIR__ . '/../repositories/reservations-repository.php';
require_once __DIR__ . '/../repositories/reservation-games-repository.php';
require_once __DIR__ . '/../repositories/tables-repository.php';
require_once __DIR__ . '/../repositories/theme-repository.php';
require_once __DIR__ . '/../repositories/vibe-repository.php';

$tableId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$table = Tables::getById($connection, $tableId);
if (!$table) {
    die("Meja tidak ditemukan");
}

$games = GamesRepository::getForBooking($connection);
$themes = ThemeRepository::getAll($connection);
$vibes = VibeRepository::getAll($connection);
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int) $_SESSION['user_id'];
    $date = trim($_POST['reservation_date'] ?? '');
    $startHour = (int) ($_POST['start_time'] ?? 0);
    $endHour = (int) ($_POST['end_time'] ?? 0);
    $guestCount = (int) ($_POST['guest_count'] ?? 0);
    $selectedGameIds = isset($_POST['games']) && is_array($_POST['games'])
        ? array_unique(array_map('intval', $_POST['games']))
        : [];

    $dateObject = $date === ''
        ? false
        : DateTime::createFromFormat('!Y-m-d', $date);
    $isDateValid = $dateObject && $dateObject->format('Y-m-d') === $date;

    if (!$isDateValid || $date < date('Y-m-d')) {
        $message = "Tanggal tidak boleh sebelum hari ini";
    } elseif ($startHour < 9 || $endHour > 20 || $endHour <= $startHour) {
        $message = "Jam selesai harus lebih besar dari jam mulai (09:00 - 20:00)";
    } elseif ($guestCount < 1 || $guestCount > $table['max_capacity']) {
        $message = "Jumlah tamu maksimal " . $table['max_capacity'] . " orang";
    } else {
        $startTime = sprintf("%02d:00:00", $startHour);
        $endTime = sprintf("%02d:00:00", $endHour);
        if (ReservationsRepository::hasConflict($connection, $tableId, $date, $startTime, $endTime)) {
            $message = "Jadwal tersebut sudah dibooking, pilih jam lain";
        } else {
            $gamePrices = [];
            foreach ($games as $game) {
                $gamePrices[$game['id']] = $game['price'];
            }

            $total = $table['price'] * ($endHour - $startHour);
            foreach ($selectedGameIds as $gameId) {
                if (isset($gamePrices[$gameId])) {
                    $total += $gamePrices[$gameId];
                }
            }

            mysqli_begin_transaction($connection);
            try {
                $reservationId = ReservationsRepository::create(
                    $connection,
                    $userId,
                    $tableId,
                    $date,
                    $startTime,
                    $endTime,
                    $guestCount,
                    $total
                );

                foreach ($selectedGameIds as $gameId) {
                    if (isset($gamePrices[$gameId])) {
                        ReservationGamesRepository::create(
                            $connection,
                            $reservationId,
                            $gameId,
                            $gamePrices[$gameId]
                        );
                    }
                }

                mysqli_commit($connection);
                header("Location: payment.php?id=$reservationId&success=1");
                exit;
            } catch (mysqli_sql_exception $exception) {
                mysqli_rollback($connection);
                error_log($exception->getMessage());
                $message = "Gagal menyimpan booking. Silakan coba lagi.";
            }
        }
    }
}
