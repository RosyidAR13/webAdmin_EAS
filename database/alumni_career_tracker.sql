CREATE DATABASE IF NOT EXISTS sim_alumni_career CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sim_alumni_career;

DROP TABLE IF EXISTS interactions;
DROP TABLE IF EXISTS job_applications;
DROP TABLE IF EXISTS job_vacancies;
DROP TABLE IF EXISTS companies;
DROP TABLE IF EXISTS alumni;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(50) NOT NULL DEFAULT 'Administrator',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE alumni (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(40) NOT NULL UNIQUE,
  nama VARCHAR(140) NOT NULL,
  email VARCHAR(140) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  program_studi VARCHAR(120) NOT NULL,
  angkatan YEAR NOT NULL,
  tahun_lulus YEAR NOT NULL,
  gender ENUM('Laki-laki','Perempuan') DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  status_kerja ENUM('Bekerja','Mencari Kerja','Wirausaha','Studi Lanjut','Belum Terdata') DEFAULT 'Belum Terdata',
  current_company VARCHAR(150) DEFAULT NULL,
  current_position VARCHAR(150) DEFAULT NULL,
  linkedin VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE companies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_perusahaan VARCHAR(160) NOT NULL,
  sektor VARCHAR(120) DEFAULT NULL,
  email VARCHAR(140) DEFAULT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  website VARCHAR(180) DEFAULT NULL,
  pic_name VARCHAR(120) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE job_vacancies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  title VARCHAR(180) NOT NULL,
  position_type ENUM('Full Time','Part Time','Internship','Freelance','Contract') DEFAULT 'Full Time',
  location VARCHAR(150) DEFAULT NULL,
  salary_min DECIMAL(15,2) DEFAULT NULL,
  salary_max DECIMAL(15,2) DEFAULT NULL,
  deadline DATE DEFAULT NULL,
  requirements TEXT DEFAULT NULL,
  status ENUM('Open','Closed') DEFAULT 'Open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_job_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE job_applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alumni_id INT NOT NULL,
  job_id INT DEFAULT NULL,
  company_id INT DEFAULT NULL,
  applied_date DATE NOT NULL,
  status ENUM('Lamaran Masuk','Diproses','Interview','Diterima','Ditolak','Kontrak') DEFAULT 'Lamaran Masuk',
  feedback TEXT DEFAULT NULL,
  start_work_date DATE DEFAULT NULL,
  salary DECIMAL(15,2) DEFAULT NULL,
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_app_alumni FOREIGN KEY (alumni_id) REFERENCES alumni(id) ON DELETE CASCADE,
  CONSTRAINT fk_app_job FOREIGN KEY (job_id) REFERENCES job_vacancies(id) ON DELETE SET NULL,
  CONSTRAINT fk_app_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE interactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  alumni_id INT NOT NULL,
  interaction_type ENUM('Telepon','Email','WhatsApp','Tracer Study','Event','Konseling Karier') DEFAULT 'WhatsApp',
  subject VARCHAR(180) NOT NULL,
  interaction_date DATE NOT NULL,
  notes TEXT DEFAULT NULL,
  follow_up_date DATE DEFAULT NULL,
  status ENUM('Pending','Follow Up','Selesai') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_interaction_alumni FOREIGN KEY (alumni_id) REFERENCES alumni(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name, email, password, role) VALUES
('Admin Alumni', 'admin@kampus.ac.id', '$2y$12$PF3THj9RX7bDT6S5LxIpGuM9/JLM1aSBm8m764pZMZs7Yt/S/yvbe', 'Administrator'),
('Bursa Kerja Khusus', 'bkk@kampus.ac.id', '$2y$12$PF3THj9RX7bDT6S5LxIpGuM9/JLM1aSBm8m764pZMZs7Yt/S/yvbe', 'Career Officer');

INSERT INTO alumni (nim, nama, email, phone, program_studi, angkatan, tahun_lulus, gender, alamat, status_kerja, current_company, current_position, linkedin) VALUES
('202001001', 'Alya Maharani', 'alya.maharani@example.com', '081234567801', 'Sistem Informasi', 2020, 2024, 'Perempuan', 'Palembang', 'Bekerja', 'PT Nusantara Digital', 'Junior System Analyst', 'https://linkedin.com/in/alyamaharani'),
('202001002', 'Raka Pratama', 'raka.pratama@example.com', '081234567802', 'Teknik Informatika', 2020, 2024, 'Laki-laki', 'Jakarta', 'Mencari Kerja', NULL, NULL, 'https://linkedin.com/in/rakapratama'),
('201901010', 'Nadia Lestari', 'nadia.lestari@example.com', '081234567803', 'Manajemen', 2019, 2023, 'Perempuan', 'Bandung', 'Wirausaha', 'Nadia Creative Studio', 'Owner', NULL),
('201901011', 'Fajar Ramadhan', 'fajar.ramadhan@example.com', '081234567804', 'Akuntansi', 2019, 2023, 'Laki-laki', 'Surabaya', 'Bekerja', 'KAP Mitra Utama', 'Audit Associate', NULL),
('202101003', 'Sinta Dewi', 'sinta.dewi@example.com', '081234567805', 'Sistem Informasi', 2021, 2025, 'Perempuan', 'Yogyakarta', 'Studi Lanjut', NULL, NULL, NULL),
('202001006', 'Bagas Saputra', 'bagas.saputra@example.com', '081234567806', 'Teknik Informatika', 2020, 2024, 'Laki-laki', 'Semarang', 'Bekerja', 'PT Solusi Data Indonesia', 'Data Analyst', NULL);

INSERT INTO companies (nama_perusahaan, sektor, email, phone, website, pic_name, alamat) VALUES
('PT Nusantara Digital', 'Teknologi Informasi', 'hr@nusantaradigital.co.id', '021-5551001', 'https://nusantaradigital.co.id', 'Dimas HRD', 'Jakarta Selatan'),
('PT Solusi Data Indonesia', 'Data & Analytics', 'career@solusidata.id', '021-5551002', 'https://solusidata.id', 'Maya Rekrutmen', 'Jakarta Pusat'),
('KAP Mitra Utama', 'Akuntansi dan Audit', 'recruitment@kapmitra.co.id', '031-5552001', 'https://kapmitra.co.id', 'Budi Santoso', 'Surabaya'),
('CV Edukarya Media', 'Pendidikan dan Media', 'hr@edukarya.id', '0711-5553001', 'https://edukarya.id', 'Intan Permata', 'Palembang');

INSERT INTO job_vacancies (company_id, title, position_type, location, salary_min, salary_max, deadline, requirements, status) VALUES
(1, 'Junior Web Developer', 'Full Time', 'Jakarta Selatan', 5000000, 7500000, '2026-07-31', 'Menguasai PHP, MySQL, HTML, CSS, dan Git. Fresh graduate dipersilakan melamar.', 'Open'),
(2, 'Data Analyst Trainee', 'Full Time', 'Jakarta Pusat', 4500000, 6500000, '2026-08-15', 'Memahami Excel, SQL dasar, visualisasi data, dan statistik deskriptif.', 'Open'),
(3, 'Audit Associate', 'Contract', 'Surabaya', 4000000, 6000000, '2026-07-20', 'Lulusan Akuntansi, teliti, memahami siklus audit, dan mampu bekerja dalam tim.', 'Open'),
(4, 'Content Education Officer', 'Internship', 'Palembang', 1500000, 2500000, '2026-06-30', 'Mampu membuat konten edukasi, terbiasa menggunakan Canva, dan komunikatif.', 'Closed');

INSERT INTO job_applications (alumni_id, job_id, company_id, applied_date, status, feedback, start_work_date, salary, notes) VALUES
(2, 1, 1, '2026-06-01', 'Interview', 'Sudah lolos seleksi administrasi dan dijadwalkan interview HR.', NULL, NULL, 'Perlu follow up hasil interview.'),
(1, 1, 1, '2026-05-10', 'Diterima', 'Diterima sebagai Junior System Analyst melalui jalur rekomendasi alumni.', '2026-06-01', 6500000, 'Sudah mulai bekerja.'),
(6, 2, 2, '2026-05-22', 'Diterima', 'Kemampuan SQL dan dashboard sesuai kebutuhan perusahaan.', '2026-06-10', 6000000, 'Monitoring adaptasi kerja bulan pertama.'),
(4, 3, 3, '2026-04-18', 'Kontrak', 'Kontrak kerja 12 bulan.', '2026-05-01', 5200000, 'Perpanjangan kontrak menunggu evaluasi kinerja.');

INSERT INTO interactions (alumni_id, interaction_type, subject, interaction_date, notes, follow_up_date, status) VALUES
(1, 'WhatsApp', 'Konfirmasi data pekerjaan terbaru', '2026-06-05', 'Alumni mengonfirmasi posisi dan perusahaan terbaru.', NULL, 'Selesai'),
(2, 'Konseling Karier', 'Pendampingan persiapan interview', '2026-06-08', 'Diberikan masukan CV, portofolio, dan simulasi pertanyaan interview.', '2026-06-22', 'Follow Up'),
(3, 'Tracer Study', 'Pengisian tracer study alumni wirausaha', '2026-06-11', 'Alumni menjalankan usaha desain konten digital.', NULL, 'Selesai'),
(6, 'Email', 'Monitoring adaptasi kerja', '2026-06-12', 'Perlu evaluasi ulang setelah satu bulan bekerja.', '2026-07-12', 'Pending');
