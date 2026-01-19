-- File SQL để chuẩn bị dữ liệu test cho API Booking
-- Chạy file này trong phpMyAdmin hoặc MySQL Workbench

-- 1. Tạo Client (Khách hàng)
INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `phone_number`, `role`, `is_active`, `created_at`, `updated_at`) 
VALUES 
(1, 'client_test', 'client@test.com', '$2y$12$abcdefghijklmnopqrstuvwxyz123456789', '0901234567', 'Client', 1, NOW(), NOW());

-- 2. Tạo Stylist (Nhân viên)
INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `phone_number`, `role`, `is_active`, `created_at`, `updated_at`) 
VALUES 
(2, 'stylist_anna', 'anna@zenstyle.com', '$2y$12$abcdefghijklmnopqrstuvwxyz123456789', '0912345678', 'Stylist', 1, NOW(), NOW());

-- 3. Tạo các dịch vụ
INSERT INTO `services` (`service_id`, `service_name`, `price`, `duration_minutes`, `description`, `category`, `created_at`, `updated_at`) 
VALUES 
(1, 'Cắt tóc nam cơ bản', 100000.00, 60, 'Dịch vụ cắt tóc nam chuyên nghiệp', 'Hair', NOW(), NOW()),
(2, 'Uốn tóc nữ', 500000.00, 120, 'Uốn tóc theo xu hướng mới', 'Hair', NOW(), NOW()),
(3, 'Nhuộm tóc', 800000.00, 180, 'Nhuộm tóc màu thời trang', 'Hair', NOW(), NOW());
