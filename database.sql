-- Database: perpustakaan
-- Sistem Perpustakaan dengan CodeIgniter 3

CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- Tabel Users (Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'superadmin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Books
CREATE TABLE IF NOT EXISTS books (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100),
    publication_year YEAR,
    isbn VARCHAR(20),
    category_id INT(11),
    stock INT(11) DEFAULT 0,
    available INT(11) DEFAULT 0,
    cover_image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Members (Anggota)
CREATE TABLE IF NOT EXISTS members (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    member_code VARCHAR(50) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    gender ENUM('L', 'P') DEFAULT 'L',
    birth_date DATE,
    join_date DATE,
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Borrowings (Peminjaman)
CREATE TABLE IF NOT EXISTS borrowings (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    borrowing_code VARCHAR(50) NOT NULL UNIQUE,
    member_id INT(11) NOT NULL,
    book_id INT(11) NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    notes TEXT,
    created_by INT(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Fines (Denda)
CREATE TABLE IF NOT EXISTS fines (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    borrowing_id INT(11) NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    days_late INT(11) NOT NULL DEFAULT 0,
    status ENUM('unpaid', 'paid') DEFAULT 'unpaid',
    paid_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (borrowing_id) REFERENCES borrowings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Settings
CREATE TABLE IF NOT EXISTS settings (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@perpustakaan.com', 'superadmin');
-- Password: password

-- Insert Default Categories
INSERT INTO categories (name, description) VALUES
('Fiksi', 'Buku-buku fiksi dan novel'),
('Non-Fiksi', 'Buku-buku non-fiksi'),
('Teknologi', 'Buku tentang teknologi dan komputer'),
('Sejarah', 'Buku sejarah dan biografi'),
('Sains', 'Buku sains dan penelitian'),
('Agama', 'Buku-buku keagamaan'),
('Pendidikan', 'Buku pendidikan dan pembelajaran'),
('Bisnis', 'Buku bisnis dan ekonomi');

-- Insert Sample Books
INSERT INTO books (code, title, author, publisher, publication_year, isbn, category_id, stock, available, description) VALUES
('BK001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, '9789793062792', 1, 5, 5, 'Novel tentang kehidupan anak-anak di Belitung'),
('BK002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, '9789799731234', 1, 3, 3, 'Novel sejarah Indonesia'),
('BK003', 'Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '9780132350884', 3, 4, 4, 'Panduan menulis kode yang bersih'),
('BK004', 'Sapiens', 'Yuval Noah Harari', 'Harper', 2011, '9780062316097', 4, 3, 3, 'Sejarah singkat umat manusia'),
('BK005', 'The Lean Startup', 'Eric Ries', 'Crown Business', 2011, '9780307887894', 8, 2, 2, 'Panduan membangun startup'),
('BK006', 'Atomic Habits', 'James Clear', 'Avery', 2018, '9780735211292', 7, 5, 5, 'Cara membangun kebiasaan baik'),
('BK007', 'Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, '9786024246945', 2, 4, 4, 'Filsafat Yunani untuk kehidupan'),
('BK008', 'Sejarah Dunia Yang Disembunyikan', 'Jonathan Black', 'Alvabet', 2007, '9789791685214', 4, 2, 2, 'Sejarah rahasia dunia');

-- Insert Sample Members
INSERT INTO members (member_code, username, password, full_name, email, phone, address, gender, birth_date, join_date, status) VALUES
('M001', 'budi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'budi@email.com', '081234567890', 'Jl. Merdeka No. 10, Jakarta', 'L', '1995-05-15', '2024-01-10', 'active'),
('M002', 'siti', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siti Nurhaliza', 'siti@email.com', '081234567891', 'Jl. Sudirman No. 20, Jakarta', 'P', '1998-08-20', '2024-01-15', 'active'),
('M003', 'ahmad', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmad Fauzi', 'ahmad@email.com', '081234567892', 'Jl. Gatot Subroto No. 30, Jakarta', 'L', '1997-03-10', '2024-02-01', 'active');
-- Password untuk semua: password

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value, description) VALUES
('library_name', 'Perpustakaan Digital', 'Nama perpustakaan'),
('borrow_duration', '7', 'Durasi peminjaman dalam hari'),
('fine_per_day', '1000', 'Denda per hari keterlambatan (Rupiah)'),
('max_borrow', '3', 'Maksimal buku yang dapat dipinjam'),
('library_address', 'Jl. Pendidikan No. 123, Jakarta', 'Alamat perpustakaan'),
('library_phone', '021-12345678', 'Nomor telepon perpustakaan'),
('library_email', 'info@perpustakaan.com', 'Email perpustakaan');
