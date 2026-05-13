<?php
session_start();
include 'db.php';

// 1. Mark expired bookings as completed
$conn->query("
    UPDATE bookings 
    SET status='completed', payment_status='paid'
    WHERE end_time < NOW() 
    AND status IN ('confirmed','checked-in')
");



$user_id = $_SESSION['user_id'] ?? 1;

$total_query = $conn->query("SELECT COUNT(*) as total FROM parking_slots");
$total_slots = $total_query->fetch_assoc()['total'] ?? 0;

// ONLY confirmed = occupied
$booked_query = $conn->query("
SELECT COUNT(*) as booked 
FROM bookings 
WHERE status IN ('confirmed', 'checked-in')
AND payment_status != 'paid'
AND NOW() BETWEEN start_time AND end_time
");

$booked_slots = $booked_query->fetch_assoc()['booked'] ?? 0;

$available_slots = $total_slots - $booked_slots;



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Parking Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #020617);
            font-family: 'Inter', sans-serif;
            color: #e2e8f0;
        }

        /* Header */
        h1 {
            font-weight: 700;
            color: #f8fafc;
        }

        /* Stat Cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        }

        /* Slot Grid */
        .slot-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(85px, 1fr));
            gap: 15px;
            background: rgba(255, 255, 255, 0.02);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Slot Box */
        .slot-box {
            height: 85px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-weight: 600;
            transition: 0.2s;
            cursor: pointer;
        }

        .slot-box:hover {
            transform: scale(1.08);
        }

        /* Status Colors */
        .bg-available {
            background: linear-gradient(135deg, #22c55e, #15803d);
            color: #ecfdf5;
        }

        .bg-booked {
            background: linear-gradient(135deg, #ef4444, #7f1d1d);
            color: #fef2f2;
        }

        /* Label */
        .status-label {
            font-size: 0.7rem;
            opacity: 0.8;
        }

        /* Booking Section */
        .booking-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Inputs */
        .form-control,
        .form-select {
            background: #020617;
            border: 1px solid #334155;
            color: #e2e8f0;
        }

        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: none;
        }

        /* Button */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        /* Resume Box */
        .resume-box {
            background: rgba(15, 23, 42, 0.9);
            border-radius: 15px;
            padding: 15px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: white;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <h1 class="text-center mb-5">Smart Parking System</h1>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-secondary">Total Capacity</h6>
                    <h2 class="text-white"><?php echo $total_slots; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-success">Available Now</h6>
                    <h2 class="text-success"><?php echo $available_slots; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-danger">Occupied</h6>
                    <h2 class="text-danger"><?php echo $booked_slots; ?></h2>



                </div>
            </div>
        </div>

        <div class="row g-5 d-flex gap-3" style="justify-content: center; ">
            <div class="col-lg-7 ">
                <h4 class="mb-4">Live Parking Floor</h4>
                <div class="slot-grid">
                    <?php
                $result = $conn->query("
                SELECT ps.slot_id, ps.slot_number,
                        CASE 
                            WHEN EXISTS (
                                SELECT 1 FROM bookings b 
                                WHERE b.slot_id = ps.slot_id
                                AND b.status IN ('confirmed', 'checked-in')
                                AND b.payment_status = 'pending'
                                AND NOW() BETWEEN b.start_time AND b.end_time
                            ) THEN 'occupied'
                            ELSE 'available'
                        END AS slot_status
                        FROM parking_slots ps
                ");



                    if ($result && $result->num_rows > 0) {

                        while ($row = $result->fetch_assoc()) {

                        
                           $status = $row['slot_status'];

                        if ($status === 'occupied') {
                            $status_class = 'bg-booked'; //  RED
                            $status_text = 'OCCUPIED';
                        } else {
                            $status_class = 'bg-available'; // GREEN
                            $status_text = 'AVAILABLE';
                        }
                            echo "<div class='slot-box $status_class'>
                                    <span class='status-label'>$status_text</span>
                                    {$row['slot_number']}
                                </div>";
                        }
                    } else {
                        echo "<p>No slots found</p>";
                    }

                    ?>
                </div>
            </div>



            <div class="col-lg-5">

                <div class="booking-section" style="width:100%;">

                    <h4 class="text-center mb-4">Quick Reserve</h4>
                    <form action="book.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Select Available Slot</label>

                            <select name="slot_id" class="form-select" required>
                                <option value="">-- Choose a Slot --</option>
                                <?php

                             $avail_query = $conn->query("
                                SELECT ps.slot_id, ps.slot_number
                                FROM parking_slots ps
                                WHERE NOT EXISTS (
                                    SELECT 1 FROM bookings b
                                    WHERE b.slot_id = ps.slot_id
                                    AND b.status IN ('confirmed','checked-in')
                                    AND b.payment_status != 'paid'
                                    AND NOW() BETWEEN b.start_time AND b.end_time
                                )
                                ");


                                if ($avail_query && $avail_query->num_rows > 0) {
                                    while ($slot = $avail_query->fetch_assoc()) {
                                        echo "<option value='" . htmlspecialchars($slot['slot_id']) . "'>Slot #" . htmlspecialchars($slot['slot_number']) . "</option>";
                                    }
                                } else {
                                    // Fallback message if the query still returns nothing
                                    echo "<option value='' disabled>No available slots found in DB</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Start Time</label>
                                <input type="datetime-local" name="start" class="form-control" required>
                            </div>
                            <div class="col">
                                <label class="form-label">End Time</label>
                                <input type="datetime-local" name="end" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Confirm Booking</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>