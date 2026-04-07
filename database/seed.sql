-- Insert admin user
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@bookstore.com', '$2y$12$uzNDu.8OkjkmNroQDpUk3e/mwiwybI/AHrzhf8cibHzwROhbf/.Eu', 'admin');

-- Insert regular user
INSERT INTO users (name, email, password, role) VALUES 
('Regular User', 'user@bookstore.com', '$2y$10$W9uKKts5RX.hffF4N/TL1.0EjT4dw64hcWjvPd6GedgMWvmUIyTE2', 'user');

-- Insert categories
INSERT INTO categories (name) VALUES 
('Lập trình'),
('Kinh tế'),
('Văn học'),
('Khoa học'),
('Ngoại ngữ');


-- Insert sample books (you can add more as needed)
INSERT INTO books (category_id, title, author, description, cover, isbn, publisher, published_year, price, stock) VALUES 
(1, 'PHP và MySQL căn bản', 'Nguyễn Văn A', 'Sách hướng dẫn lập trình PHP và MySQL cho người mới bắt đầu', 'https://books.google.com/books/content?id=12345&printsec=frontcover&img=1&zoom=1', '978-1234567890', 'Nhà xuất bản Khoa học', 2023, 150000, 10),
(1, 'JavaScript hiện đại', 'Trần Thị B', 'Tìm hiểu JavaScript ES6+ và các framework hiện đại', 'https://books.google.com/books/content?id=67890&printsec=frontcover&img=1&zoom=1', '978-0987654321', 'Nhà xuất bản Công nghệ', 2022, 180000, 5),
(2, 'Kinh tế học vi mô', 'Lê Văn C', 'Giáo trình kinh tế học vi mô dành cho sinh viên', 'https://books.google.com/books/content?id=abcde&printsec=frontcover&img=1&zoom=1', '978-1122334455', 'Nhà xuất bản Kinh tế', 2021, 120000, 8),
(3, 'Chiến tranh và hòa bình', 'Leo Tolstoy', 'Tiểu thuyết lịch sử nổi tiếng của Nga', 'https://books.google.com/books/content?id=fghij&printsec=frontcover&img=1&zoom=1', '978-6677889900', 'Nhà xuất bản Văn học', 2020, 200000, 3),
(4, 'Vũ trụ trong vỏ hạt dẻ', 'Stephen Hawking', 'Khám phá vũ trụ qua lăng kính vật lý hiện đại', 'https://books.google.com/books/content?id=klmno&printsec=frontcover&img=1&zoom=1', '978-5566778899', 'Nhà xuất bản Khoa học', 2019, 250000, 7);