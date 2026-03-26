
CREATE DATABASE IF NOT EXISTS school_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE school_db;


CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(255) NOT NULL,
    email       VARCHAR(255) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    phone       VARCHAR(50)  DEFAULT NULL,
    role        ENUM('admin', 'parent', 'staff') NOT NULL DEFAULT 'parent',
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Default admin account (password = "password")
INSERT INTO users (full_name, email, password, role)
VALUES ('System Admin', 'admin@bishopstuart.ac.ug', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE id = id;


CREATE TABLE IF NOT EXISTS applications (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    student_first_name   VARCHAR(100) NOT NULL,
    student_last_name    VARCHAR(100) NOT NULL,
    date_of_birth        DATE         NOT NULL,
    gender               ENUM('male', 'female') NOT NULL,
    class_applied        VARCHAR(50)  NOT NULL,
    nationality          VARCHAR(100) NOT NULL DEFAULT 'Ugandan',
    parent_name          VARCHAR(255) NOT NULL,
    parent_email         VARCHAR(255) NOT NULL,
    parent_phone         VARCHAR(50)  NOT NULL,
    parent_relation      VARCHAR(100) NOT NULL,
    parent_address       TEXT         DEFAULT NULL,
    previous_school      VARCHAR(255) DEFAULT NULL,
    previous_class       VARCHAR(50)  DEFAULT NULL,
    reason_for_transfer  TEXT         DEFAULT NULL,
    birth_cert_url       VARCHAR(500) DEFAULT NULL,
    report_card_url      VARCHAR(500) DEFAULT NULL,
    status               ENUM('pending', 'approved', 'rejected', 'waitlisted') NOT NULL DEFAULT 'pending',
    admin_notes          TEXT         DEFAULT NULL,
    user_id              INT          DEFAULT NULL,
    created_at           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE IF NOT EXISTS gallery (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    title         VARCHAR(255) NOT NULL,
    image_url     VARCHAR(500) NOT NULL,
    category      ENUM('sports', 'academics', 'events', 'general', 'graduation') NOT NULL DEFAULT 'general',
    description   TEXT         DEFAULT NULL,
    uploaded_by   INT          DEFAULT NULL,
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE IF NOT EXISTS activities (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255) NOT NULL,
    description TEXT         NOT NULL,
    category    ENUM('sports', 'clubs', 'events', 'academics', 'general') NOT NULL DEFAULT 'general',
    image_url   VARCHAR(500) DEFAULT NULL,
    date        DATE         DEFAULT NULL,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    email       VARCHAR(255) NOT NULL,
    phone       VARCHAR(50)  DEFAULT NULL,
    subject     VARCHAR(255) NOT NULL,
    message     TEXT         NOT NULL,
    is_read     TINYINT(1)   NOT NULL DEFAULT 0,
    replied_at  DATETIME     DEFAULT NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS announcements (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(255) NOT NULL,
    content      TEXT         NOT NULL,
    category     ENUM('news', 'events', 'academic', 'general') NOT NULL DEFAULT 'general',
    image_url    VARCHAR(500) DEFAULT NULL,
    is_published TINYINT(1)   NOT NULL DEFAULT 1,
    author_id    INT          DEFAULT NULL,
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE IF NOT EXISTS newsletters (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(255) NOT NULL UNIQUE,
    name       VARCHAR(255) DEFAULT NULL,
    is_active  TINYINT(1)   NOT NULL DEFAULT 1,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS testimonials (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(255) NOT NULL,
    role        VARCHAR(255) NOT NULL,
    content     TEXT         NOT NULL,
    image_url   VARCHAR(500) DEFAULT NULL,
    rating      TINYINT(1)   NOT NULL DEFAULT 5,
    is_active   TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);


INSERT INTO announcements (title, content, category, is_published) VALUES
('Welcome Back to Term 2 2026', 'We warmly welcome all our pupils back for the second term. Classes resume on Monday 4th February 2026. Please ensure all necessary items are in order.', 'academic', 1),
('Sports Day 2026 Registration', 'Registration for the annual Sports Day is now open. All pupils should register with their class teachers by Friday 30th January 2026.', 'events', 1),
('End of Term 1 Examinations', 'End of term examinations will commence on Friday 30th January 2026. Please ensure all school fees are paid before the examination week begins.', 'academic', 1);


INSERT INTO activities (title, description, category, is_active) VALUES
('Football Club', 'Our school football team competes in the Mbarara Primary Schools Football League. Training sessions are held every Tuesday and Thursday afternoon.', 'sports', 1),
('Science Club', 'Explore the wonders of science through hands-on experiments and competitions. The club meets every Wednesday afternoon in the science room.', 'clubs', 1),
('Music and Choir', 'Join our vibrant school choir and music program. Perform at school events and inter-school competitions throughout the year.', 'clubs', 1),
('Athletics', 'Track and field training for the national primary schools competitions. Open to all classes from Primary 3 upwards.', 'sports', 1),
('Debate Club', 'Sharpen your public speaking and critical thinking skills. The club competes in district and regional debates every term.', 'clubs', 1),
('Annual Prize Giving', 'Celebrated annually at the end of the school year, recognizing academic excellence, sports achievements, and outstanding discipline.', 'events', 1);


INSERT INTO testimonials (author_name, role, content, rating, is_active) VALUES
('Mr. John Tumusiime', 'Parent of P.6 Pupil', 'Bishop Stuart has truly transformed my child. The discipline and academic standards are exceptional. We are so proud of our daughter''s remarkable progress this year.', 5, 1),
('Mrs. Abaasa Grace', 'Parent of P.3 Pupil', 'The teachers here are incredibly dedicated and caring. My son loves coming to school every single day. The co-curricular activities are wonderful and well-organized.', 5, 1),
('Dr. Robert Byarugaba', 'Community Member', 'This school has been a pillar of excellence in Mbarara for decades. The values they instill in children are truly commendable and long-lasting.', 5, 1);
