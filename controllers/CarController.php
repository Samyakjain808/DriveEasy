<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/CarModel.php';

class CarController
{
    private CarModel $carModel;

    public function __construct()
    {
        $this->carModel = new CarModel();
    }

    // ─────────────────────────────────────────
    //  LIST — public
    // ─────────────────────────────────────────
    public function listCars(): void
    {
        $cars = $this->carModel->getAll();
        require __DIR__ . '/../views/cars/list.php';
    }

    // ─────────────────────────────────────────
    //  ADD — agency only
    // ─────────────────────────────────────────
    public function showAddCar(): void
    {
        requireAgency();
        require __DIR__ . '/../views/cars/add.php';
    }

    public function handleAddCar(): void
    {
        requireAgency();
        $user = currentUser();
        $data = $this->parseCarInput();

        if ($data['error']) {
            setFlash('error', $data['error']);
            header('Location: ' . BASE_URL . '/views/cars/add.php'); exit;
        }
        if ($this->carModel->vehicleNumberExists($data['vehicle_number'])) {
            setFlash('error', 'Vehicle number already registered.');
            header('Location: ' . BASE_URL . '/views/cars/add.php'); exit;
        }

        $this->carModel->create(
            $user['id'], $data['model'], $data['vehicle_number'],
            $data['seating_capacity'], $data['rent_per_day']
        );

        setFlash('success', 'Car added successfully!');
        header('Location: ' . BASE_URL . '/views/dashboard/agency.php');
        exit;
    }

    // ─────────────────────────────────────────
    //  EDIT — agency only, own cars
    // ─────────────────────────────────────────
    public function showEditCar(int $id): void
    {
        requireAgency();
        $user = currentUser();
        $car  = $this->carModel->findById($id);

        if (!$car || (int)$car['agency_id'] !== $user['id']) {
            setFlash('error', 'Car not found or access denied.');
            header('Location: ' . BASE_URL . '/views/dashboard/agency.php'); exit;
        }

        require __DIR__ . '/../views/cars/edit.php';
    }

    public function handleEditCar(int $id): void
    {
        requireAgency();
        $user = currentUser();
        $data = $this->parseCarInput();

        if ($data['error']) {
            setFlash('error', $data['error']);
            header('Location: ' . BASE_URL . '/views/cars/edit.php?id=' . $id); exit;
        }
        if ($this->carModel->vehicleNumberExists($data['vehicle_number'], $id)) {
            setFlash('error', 'Vehicle number already registered to another car.');
            header('Location: ' . BASE_URL . '/views/cars/edit.php?id=' . $id); exit;
        }

        $updated = $this->carModel->update(
            $id, $user['id'], $data['model'], $data['vehicle_number'],
            $data['seating_capacity'], $data['rent_per_day']
        );

        if (!$updated) {
            setFlash('error', 'Update failed — car not found or access denied.');
        } else {
            setFlash('success', 'Car updated successfully!');
        }

        header('Location: ' . BASE_URL . '/views/dashboard/agency.php');
        exit;
    }

    // ─────────────────────────────────────────
    //  DELETE — agency only, own cars
    // ─────────────────────────────────────────
    public function handleDeleteCar(int $id): void
    {
        requireAgency();
        $user = currentUser();
        $deleted = $this->carModel->delete($id, $user['id']);

        if ($deleted) {
            setFlash('success', 'Car deleted.');
        } else {
            setFlash('error', 'Delete failed — car not found or access denied.');
        }

        header('Location: ' . BASE_URL . '/views/dashboard/agency.php');
        exit;
    }

    // ─────────────────────────────────────────
    //  SHARED INPUT PARSING
    // ─────────────────────────────────────────
    private function parseCarInput(): array
    {
        $model           = trim(filter_input(INPUT_POST, 'model',            FILTER_DEFAULT) ?? '');
        $vehicleNumber   = strtoupper(trim(filter_input(INPUT_POST, 'vehicle_number', FILTER_DEFAULT) ?? ''));
        $seatingCapacity = (int) filter_input(INPUT_POST, 'seating_capacity', FILTER_VALIDATE_INT);
        $rentPerDay      = (float) filter_input(INPUT_POST, 'rent_per_day',   FILTER_VALIDATE_FLOAT);

        $error = null;
        if (empty($model))         $error = 'Car model is required.';
        elseif (empty($vehicleNumber))   $error = 'Vehicle number is required.';
        elseif ($seatingCapacity < 1 || $seatingCapacity > 20) $error = 'Seating capacity must be 1–20.';
        elseif ($rentPerDay <= 0)        $error = 'Rent per day must be greater than 0.';

        return [
            'model'            => $model,
            'vehicle_number'   => $vehicleNumber,
            'seating_capacity' => $seatingCapacity,
            'rent_per_day'     => $rentPerDay,
            'error'            => $error,
        ];
    }
}
