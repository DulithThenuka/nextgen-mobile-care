<?php

class Admin extends Controller
{
    private $adminModel;
    private $productModel;
    private $bookingModel;
    private $orderRequestModel;
    private $contactModel;

    public function __construct()
    {
        $this->startSession();
        $this->adminModel = $this->model('AdminModel');
        $this->productModel = $this->model('Product');
        $this->bookingModel = $this->model('Booking');
        $this->orderRequestModel = $this->model('OrderRequest');
        $this->contactModel = $this->model('Contact');
    }

    public function index()
    {
        $this->dashboard();
    }

    public function login()
    {
        if (!empty($_SESSION['admin_id'])) {
            header('Location: ' . URLROOT . '/admin/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostWithCsrf();

            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $admin = $this->adminModel->login($username, $password);

            if ($admin) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin->id;
                $_SESSION['admin_username'] = $admin->username;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                header('Location: ' . URLROOT . '/admin/dashboard');
                exit;
            }

            $this->view('admin/login', ['error' => 'Invalid username or password']);
            return;
        }

        $this->view('admin/login');
    }

    public function dashboard()
    {
        $this->requireAdmin();

        $orderStatusData = $this->orderRequestModel->getOrderStatusCounts();
        $productCategoryData = $this->productModel->getProductsByCategory();
        $bookingStatusData = $this->bookingModel->getBookingStatusCounts();

        $orderLabels = [];
        $orderCounts = [];

        foreach ($orderStatusData as $row) {
            $orderLabels[] = $row->status;
            $orderCounts[] = $row->total;
        }

        $categoryLabels = [];
        $categoryCounts = [];

        foreach ($productCategoryData as $row) {
            $categoryLabels[] = $row->category;
            $categoryCounts[] = $row->total;
        }

        $bookingLabels = [];
        $bookingCounts = [];

        foreach ($bookingStatusData as $row) {
            $bookingLabels[] = $row->status;
            $bookingCounts[] = $row->total;
        }

        $monthlyBookingsData = $this->bookingModel->getMonthlyBookings();
        $monthlyOrdersData = $this->orderRequestModel->getMonthlyOrders();
        $monthlyMessagesData = $this->contactModel->getMonthlyMessages();

        $monthLabels = [];
        $bookingMonthlyMap = [];
        $orderMonthlyMap = [];
        $messageMonthlyMap = [];

        $buildKey = function ($row) {
            return sprintf('%04d-%02d', (int)$row->year_num, (int)$row->month_num);
        };

        foreach ($monthlyBookingsData as $row) {
            $key = $buildKey($row);
            $monthLabels[$key] = $row->month_label;
            $bookingMonthlyMap[$key] = $row->total;
        }

        foreach ($monthlyOrdersData as $row) {
            $key = $buildKey($row);
            $monthLabels[$key] = $row->month_label;
            $orderMonthlyMap[$key] = $row->total;
        }

        foreach ($monthlyMessagesData as $row) {
            $key = $buildKey($row);
            $monthLabels[$key] = $row->month_label;
            $messageMonthlyMap[$key] = $row->total;
        }

        ksort($monthLabels);

        $months = [];
        $monthlyBookingCounts = [];
        $monthlyOrderCounts = [];
        $monthlyMessageCounts = [];

        foreach ($monthLabels as $key => $label) {
            $months[] = $label;
            $monthlyBookingCounts[] = $bookingMonthlyMap[$key] ?? 0;
            $monthlyOrderCounts[] = $orderMonthlyMap[$key] ?? 0;
            $monthlyMessageCounts[] = $messageMonthlyMap[$key] ?? 0;
        }

        $lowStockCount = $this->productModel->getLowStockCount();
        $outOfStockCount = $this->productModel->getOutOfStockCount();

        $data = [
            'title' => 'Admin Dashboard',
            'productCount' => $this->productModel->getProductCount(),
            'bookingCount' => $this->bookingModel->getTotalBookings(),
            'orderCount' => $this->orderRequestModel->getTotalOrders(),
            'messageCount' => $this->contactModel->getTotalMessages(),
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'totalStockAlerts' => $lowStockCount + $outOfStockCount,
            'recentBookings' => $this->bookingModel->getRecentBookings(5),
            'recentOrders' => $this->orderRequestModel->getRecentOrders(5),
            'recentMessages' => $this->contactModel->getRecentMessages(5),
            'lowStockProducts' => $this->productModel->getLowStockProducts(5),
            'orderLabels' => $orderLabels,
            'orderCounts' => $orderCounts,
            'categoryLabels' => $categoryLabels,
            'categoryCounts' => $categoryCounts,
            'bookingLabels' => $bookingLabels,
            'bookingCounts' => $bookingCounts,
            'months' => $months,
            'monthlyBookingCounts' => $monthlyBookingCounts,
            'monthlyOrderCounts' => $monthlyOrderCounts,
            'monthlyMessageCounts' => $monthlyMessageCounts
        ];

        $this->view('admin/dashboard', $data);
    }

    public function logout()
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();

        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: ' . URLROOT . '/admin/login');
        exit;
    }

    public function products()
    {
        $this->requireAdmin();

        $products = $this->productModel->getProducts();
        $this->view('admin/products', ['products' => $products]);
    }

    public function addProduct()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostWithCsrf();

            [$values, $errors] = $this->validateProductInput($_POST);
            [$imageName, $imageError] = $this->handleImageUpload($_FILES['image'] ?? null);

            if ($imageError !== null) {
                $errors['image_err'] = $imageError;
            }

            if (!empty($errors)) {
                $this->view('admin/add_product', array_merge($values, $errors));
                return;
            }

            $this->productModel->addProduct(
                $values['name'],
                $values['description'],
                $values['price'],
                $imageName ?? 'default.png',
                $values['category'],
                (int)$values['stock']
            );

            header('Location: ' . URLROOT . '/admin/products');
            exit;
        }

        $this->view('admin/add_product');
    }

    public function editProduct($id)
    {
        $this->requireAdmin();

        $product = $this->productModel->getProductById($id);
        if (!$product) {
            http_response_code(404);
            exit('Product not found');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostWithCsrf();

            [$values, $errors] = $this->validateProductInput($_POST);
            [$uploadedImage, $imageError] = $this->handleImageUpload($_FILES['image'] ?? null);
            if ($imageError !== null) {
                $errors['image_err'] = $imageError;
            }

            if (!empty($errors)) {
                $productPreview = (object) array_merge((array) $product, $values);
                $this->view('admin/product_form', [
                    'product' => $productPreview,
                    'errors' => $errors,
                ]);
                return;
            }

            $imageName = $uploadedImage ?? $product->image;

            $this->productModel->updateProduct(
                $id,
                $values['name'],
                $values['description'],
                $values['price'],
                $imageName,
                $values['category'],
                (int)$values['stock']
            );

            header('Location: ' . URLROOT . '/admin/products');
            exit;
        }

        $this->view('admin/product_form', ['product' => $product]);
    }

    public function deleteProduct($id)
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();

        if ($this->productModel->deleteProduct($id)) {
            header('Location: ' . URLROOT . '/admin/products');
            exit;
        }

        http_response_code(500);
        exit('Failed to delete product');
    }

    public function bookings()
    {
        $this->requireAdmin();

        $bookings = $this->bookingModel->getAllBookings();
        $this->view('admin/bookings', ['bookings' => $bookings]);
    }

    public function messages()
    {
        $this->requireAdmin();

        $messages = $this->contactModel->getAllMessages();
        $this->view('admin/messages', ['messages' => $messages]);
    }

    public function orders()
    {
        $this->requireAdmin();

        $orders = $this->orderRequestModel->getAllOrderRequests();
        $this->view('admin/orders', ['orders' => $orders]);
    }

    private function updateOrderStatus($id, $status)
    {
        $allowedStatuses = ['Approved', 'Rejected'];
        if (!in_array($status, $allowedStatuses, true)) {
            http_response_code(400);
            exit('Invalid order status');
        }

        if ($status === 'Approved') {
            $result = $this->orderRequestModel->approveOrder($id);
            if (!$result['ok']) {
                http_response_code($result['code']);
                exit(htmlspecialchars($result['message']));
            }
        } else {
            $order = $this->orderRequestModel->getById($id);
            if (!$order) {
                http_response_code(404);
                exit('Order not found');
            }
            if (strcasecmp(trim($order->status ?? ''), 'Pending') !== 0) {
                http_response_code(409);
                exit('Order has already been processed');
            }
            $this->orderRequestModel->updateStatus($id, $status);
        }

        header('Location: ' . URLROOT . '/admin/orders');
        exit;
    }

    public function approve_order($id)
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();
        $this->updateOrderStatus($id, 'Approved');
    }

    public function reject_order($id)
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();
        $this->updateOrderStatus($id, 'Rejected');
    }

    public function view_order($id)
    {
        $this->requireAdmin();

        $order = $this->orderRequestModel->getById($id);

        if (!$order) {
            http_response_code(404);
            exit('Order not found');
        }

        $this->view('admin/order_view', ['order' => $order]);
    }

    public function delete_order($id)
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();

        if ($this->orderRequestModel->deleteOrderRequest($id)) {
            header('Location: ' . URLROOT . '/admin/orders');
            exit;
        }

        http_response_code(500);
        exit('Failed to delete order');
    }

    public function view_booking($id)
    {
        $this->requireAdmin();

        $booking = $this->bookingModel->getBookingById($id);

        if (!$booking) {
            http_response_code(404);
            exit('Booking not found');
        }

        $this->view('admin/booking_view', ['booking' => $booking]);
    }

    public function edit_booking($id)
    {
        $this->requireAdmin();

        $booking = $this->bookingModel->getBookingById($id);

        if (!$booking) {
            http_response_code(404);
            exit('Booking not found');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostWithCsrf();

            $status = trim($_POST['status'] ?? '');
            $allowedStatuses = ['Pending', 'Confirmed', 'In Progress', 'Completed', 'Cancelled'];
            if (!in_array($status, $allowedStatuses, true)) {
                http_response_code(400);
                exit('Invalid booking status');
            }

            if ($this->bookingModel->updateStatus($id, $status)) {
                header('Location: ' . URLROOT . '/admin/bookings');
                exit;
            }

            http_response_code(500);
            exit('Failed to update booking');
        }

        $this->view('admin/booking_form', ['booking' => $booking]);
    }

    public function delete_booking($id)
    {
        $this->requireAdmin();
        $this->requirePostWithCsrf();

        if ($this->bookingModel->deleteBooking($id)) {
            header('Location: ' . URLROOT . '/admin/bookings');
            exit;
        }

        http_response_code(500);
        exit('Failed to delete booking');
    }

    private function validateProductInput($input)
    {
        $values = [
            'name' => trim($input['name'] ?? ''),
            'description' => trim($input['description'] ?? ''),
            'price' => trim($input['price'] ?? ''),
            'category' => trim($input['category'] ?? ''),
            'stock' => trim((string)($input['stock'] ?? '')),
        ];

        $errors = [];

        if ($values['name'] === '') {
            $errors['name_err'] = 'Please enter product name';
        }
        if ($values['category'] === '') {
            $errors['category_err'] = 'Please enter product category';
        }
        if ($values['description'] === '') {
            $errors['description_err'] = 'Please enter product description';
        }
        if ($values['price'] === '' || !is_numeric($values['price']) || (float)$values['price'] < 0) {
            $errors['price_err'] = 'Please enter a valid non-negative price';
        }
        if ($values['stock'] === '' || !ctype_digit($values['stock'])) {
            $errors['stock_err'] = 'Please enter a valid non-negative whole number for stock';
        }

        return [$values, $errors];
    }

    private function handleImageUpload($file)
    {
        if (!$file || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'File upload failed'];
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return [null, 'Image size must be 5MB or less'];
        }

        $tmpPath = $file['tmp_name'] ?? '';
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            return [null, 'Invalid uploaded file'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        $allowedMimeMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowedMimeMap[$mime]) || @getimagesize($tmpPath) === false) {
            return [null, 'Only JPG, PNG, and WEBP image files are allowed'];
        }

        $uploadDir = dirname(APPROOT) . '/public/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $safeName = bin2hex(random_bytes(16)) . '.' . $allowedMimeMap[$mime];
        $targetPath = $uploadDir . '/' . $safeName;

        if (!move_uploaded_file($tmpPath, $targetPath)) {
            return [null, 'Could not save uploaded image'];
        }

        return [$safeName, null];
    }
}
