<?php
include_once "../config/db.php";

$sql = "
SELECT 
    r.checkin AS reserve_date,
    COUNT(*) AS cnt
FROM reservation r
WHERE r.reserve_status = 'CONFIRM'
GROUP BY r.checkin
";

$result = mysqli_query($con, $sql);

$events = [];

while ($row = mysqli_fetch_assoc($result)) {
    $events[] = [
        'title' => '예약 ' . $row['cnt'] . '건',
        'start' => $row['reserve_date'],
        'allDay' => true,
        'backgroundColor' => '#2b8aed',
        'borderColor' => '#2b8aed'
    ];
}

header('Content-Type: application/json');
echo json_encode($events);
