<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/CarModel.php';

class BookingController
{
    private BookingModel $bookingModel;
    private CarModel     $carModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->carModel     = new CarModel();
    }

    // ─────────────────────────────────────────
    //  Book a car — customer only
    // ─────────────────────────────────────────
    public function handleBook(): void
    {
        requireCustomer();
        $user = currentUser();

        $carId     = (int)   filter_input(INPUT_POST, 'car_id',     FILTER_VALIDATE_INT);
        $startDate =  trim(  filter_input(INPUT_POST, 'start_date', FILTER_DEFAULT) ?? '');
        $days      = (int)   filter_input(INPUT_POST, 'days',       FILTER_VALIDATE_INT);

        $backUrl = BASE_URL . '/views/cars/list.php';

        // Basic validation
        if ($carId <= 0 || empty($startDate) || $days <= 0) {
            setFlash('error', 'Invalid booking data. Please check all fields.');
            header('Location: ' . $backUrl); exit;
        }

        // Date must not be in the past
        $today    = new DateTime('today');
        $bookDate = DateTime::createFromFormat('Y-m-d', $startDate);
        if (!$bookDate || $bookDate < $today) {
            setFlash('error', 'Start date must be today or a future date.');
            header('Location: ' . $backUrl); exit;
        }

        // Car must exist
        $car = $this->carModel->findById($carId);
        if (!$car) {
            setFlash('error', 'Selected car not found.');
            header('Location: ' . $backUrl); exit;
        }

        // Overlap check
        if ($this->bookingModel->hasOverlap($carId, $startDate, $days)) {
            setFlash('error', 'This car is already booked for the selected dates. Please choose different dates.');
            header('Location: ' . $backUrl); exit;
        }

        $totalAmount = $days * (float) $car['rent_per_day'];
        $this->bookingModel->create($user['id'], $carId, $startDate, $days, $totalAmount);

        setFlash('success', sprintf(
            'Booking confirmed! Total: ₹%s for %d day(s) starting %s.',
            number_format($totalAmount, 2), $days, date('d M Y', strtotime($startDate))
        ));

        header('Location: ' . BASE_URL . '/views/bookings/my_bookings.php');
        exit;
    }

    // ─────────────────────────────────────────
    //  My bookings — customer
    // ─────────────────────────────────────────
    public function showMyBookings(): void
    {
        requireCustomer();
        $user     = currentUser();
        $bookings = $this->bookingModel->getByCustomer($user['id']);
        require __DIR__ . '/../views/bookings/my_bookings.php';
    }

    // ─────────────────────────────────────────
    //  Agency bookings — agency
    // ─────────────────────────────────────────
    public function showAgencyBookings(): void
    {
        requireAgency();
        $user     = currentUser();
        $bookings = $this->bookingModel->getByAgency($user['id']);
        require __DIR__ . '/../views/bookings/agency_bookings.php';
    }

    // ─────────────────────────────────────────
    //  Cancel — customer own booking
    // ─────────────────────────────────────────
    public function handleCancel(int $id): void
    {
        requireCustomer();
        $user      = currentUser();
        $cancelled = $this->bookingModel->cancel($id, $user['id']);

        if ($cancelled) {
            setFlash('success', 'Booking cancelled successfully.');
        } else {
            setFlash('error', 'Cancellation failed — booking not found or already cancelled.');
        }

        header('Location: ' . BASE_URL . '/views/bookings/my_bookings.php');
        exit;
    }
}
