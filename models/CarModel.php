<?php
require_once __DIR__ . '/../config/db.php';

class CarModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /** All cars with agency name — public listing */
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT c.*, u.name AS agency_name
             FROM cars c
             JOIN users u ON u.id = c.agency_id
             ORDER BY c.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    /** Cars belonging to one agency */
    public function getByAgency(int $agencyId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM cars WHERE agency_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$agencyId]);
        return $stmt->fetchAll();
    }

    /** Single car by id */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, u.name AS agency_name
             FROM cars c
             JOIN users u ON u.id = c.agency_id
             WHERE c.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Add a new car — returns new id */
    public function create(int $agencyId, string $model, string $vehicleNumber,
                           int $seatingCapacity, float $rentPerDay): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO cars (agency_id, model, vehicle_number, seating_capacity, rent_per_day)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$agencyId, $model, $vehicleNumber, $seatingCapacity, $rentPerDay]);
        return (int) $this->db->lastInsertId();
    }

    /** Update car details — only if owned by agency */
    public function update(int $id, int $agencyId, string $model, string $vehicleNumber,
                           int $seatingCapacity, float $rentPerDay): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE cars
             SET model = ?, vehicle_number = ?, seating_capacity = ?, rent_per_day = ?
             WHERE id = ? AND agency_id = ?'
        );
        $stmt->execute([$model, $vehicleNumber, $seatingCapacity, $rentPerDay, $id, $agencyId]);
        return $stmt->rowCount() > 0;
    }

    /** Delete car — only if owned by agency */
    public function delete(int $id, int $agencyId): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM cars WHERE id = ? AND agency_id = ?'
        );
        $stmt->execute([$id, $agencyId]);
        return $stmt->rowCount() > 0;
    }

    /** Check if vehicle_number already used (optionally exclude a car id for edits) */
    public function vehicleNumberExists(string $vehicleNumber, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT 1 FROM cars WHERE vehicle_number = ? AND id != ? LIMIT 1'
        );
        $stmt->execute([$vehicleNumber, $excludeId]);
        return (bool) $stmt->fetch();
    }
}
