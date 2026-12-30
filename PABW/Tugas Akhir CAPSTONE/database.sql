CREATE DATABASE IF NOT EXISTS wisata_bali
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wisata_bali;

CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    location VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    image_url TEXT NOT NULL,
    youtube_url VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    travel_date DATE NOT NULL,
    duration INT NOT NULL,
    participants INT NOT NULL,
    services TEXT NOT NULL,
    service_price BIGINT NOT NULL,
    total_price BIGINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_booking_package FOREIGN KEY (package_id)
      REFERENCES packages(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT INTO packages (name, location, description, image_url, youtube_url)
SELECT * FROM (
    SELECT 'Pesona Ubud', 'Ubud, Gianyar',
      'Jelajahi sawah terasering, seni dan budaya Bali, serta suasana desa yang menenangkan.',
      'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1200&q=85',
      'https://www.youtube.com/results?search_query=wisata+Ubud+Bali'
    UNION ALL
    SELECT 'Pantai Nusa Penida', 'Nusa Penida, Klungkung',
      'Nikmati panorama tebing, pantai berpasir putih, dan laut biru khas Nusa Penida.',
      'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1200&q=85',
      'https://www.youtube.com/results?search_query=wisata+Nusa+Penida+Bali'
    UNION ALL
    SELECT 'Pura dan Budaya Bali', 'Besakih dan sekitarnya',
      'Kunjungi tempat bersejarah dan kenali tradisi serta arsitektur pura di Pulau Dewata.',
      'https://images.unsplash.com/photo-1604999333679-b86d54738315?auto=format&fit=crop&w=1200&q=85',
      'https://www.youtube.com/results?search_query=pura+Besakih+Bali+wisata'
    UNION ALL
    SELECT 'Sunset Tanah Lot', 'Tabanan, Bali',
      'Saksikan pemandangan pura di tepi laut dan suasana matahari terbenam yang ikonik.',
      'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSbI7LN6aGkvx763zVPs5wGUmpb8e5Rp4werwJmFhr-9w&s=10',
      'https://www.youtube.com/results?search_query=sunset+Tanah+Lot+Bali'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM packages LIMIT 1);
