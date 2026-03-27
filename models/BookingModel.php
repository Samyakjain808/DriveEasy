<?php
require_once __DIR__ . '/../config/db.php';

class BookingModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Check for overlapping bookings on the same car.
     * Returns true if the proposed range conflicts with an existing confirmed booking.
     *
     * Overlap condition (interval overlap):
     *   existing_start < proposed_end  AND  existing_end > proposed_start
     */
    public function hasOverlap(int $carId, string $startDate, int $days, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare(
            "SELECT 1 FROM bookings
             WHERE car_id   = ?
               AND status   = 'confirmed'
               AND id       != ?
               AND start_date < date(?, '+' || ? || ' days')
               AND date(start_date, '+' || days || ' days') > ?
             LIMIT 1"
        );
        $stmt->execute([$carId, $excludeId, $startDate, $days, $startDate]);
        return (bool) $stmt->fetch();
    }

    /** Create a booking — returns new id */
    public function create(int $userId, int $carId, string $startDate,
                           int $days, float $totalAmount): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO bookings (user_id, car_id, start_date, days, total_amount)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $carId, $startDate, $days, $totalAmount]);
        return (int) $this->db->lastInsertId();
    }

    /** All bookings of one customer (with car + agency info) */
    public function getByCustomer(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*,
                    c.model          AS car_model,
                    c.vehicle_number,
                    c.rent_per_day,
                    u.name           AS agency_name
             FROM   bookings b
             JOIN   cars     c ON c.id = b.car_id
             JOIN   users    u ON u.id = c.agency_id
             WHERE  b.user_id = ?
             ORDER  BY b.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** All bookings for cars belonging to an agency (with customer info) */
    public function getByAgency(int $agencyId): array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*,
                    c.model          AS car_model,
                    c.vehicle_number,
                    c.rent_per_day,
                    u.name           AS customer_name,
                    u.email          AS customer_email
             FROM   bookings b
             JOIN   cars     c ON c.id    = b.car_id
             JOIN   users    u ON u.id    = b.user_id
             WHERE  c.agency_id = ?
             ORDER  BY b.created_at DESC'
        );
        $stmt->execute([$agencyId]);
        return $stmt->fetchAll();
    }

    /** Single booking by id */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*,
                    c.model, c.vehicle_number, c.rent_per_day,
                    u.name AS customer_name
             FROM   bookings b
             JOIN   cars  c ON c.id = b.car_id
             JOIN   users u ON u.id = b.user_id
             WHERE  b.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Cancel a booking (customer can only cancel own booking) */
    public function cancel(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE bookings SET status = 'cancelled'
             WHERE id = ? AND user_id = ? AND status = 'confirmed'"
        );
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }
}
