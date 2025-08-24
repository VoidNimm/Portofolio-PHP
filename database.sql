-- ==========================================================================
-- Personal Portfolio Database Schema (MySQL/MariaDB)
-- ==========================================================================

--
-- Table structure for table `projects`
--
CREATE TABLE `projects` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(255) NOT NULL UNIQUE,
  `title` VARCHAR(255) NOT NULL,
  `summary` TEXT,
  `role` VARCHAR(255),
  `stack` VARCHAR(255),
  `heroImage` VARCHAR(255),
  `galleryJSON` JSON,
  `bodyMD` TEXT,
  `url_project` VARCHAR(255),
  `url_code` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `awards`
--
CREATE TABLE `awards` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `year` INT(4) NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `issuer` VARCHAR(255),
  `url` VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `benefits`
--
CREATE TABLE `benefits` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(100),
  `description` TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `socials`
--
CREATE TABLE `socials` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `platform` VARCHAR(100) NOT NULL UNIQUE,
  `url` VARCHAR(255) NOT NULL,
  `sort_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `messages`
--
CREATE TABLE `messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Example Seed Data
--

INSERT INTO `socials` (`platform`, `url`, `sort_order`) VALUES
('LinkedIn', 'https://www.linkedin.com/', 1),
('GitHub', 'https://github.com/', 2),
('Dribbble', 'https://dribbble.com/', 3),
('X', 'https://twitter.com/', 4),
('Instagram', 'https://www.instagram.com/', 5);

INSERT INTO `awards` (`year`, `name`, `issuer`, `url`) VALUES
(2023, 'Best Portfolio Design', 'Awwwards', 'https://awwwards.com'),
(2022, 'Developer of the Year', 'The Webby Awards', 'https://webbyawards.com'),
(2021, 'Top Talent', 'Toptal', 'https://toptal.com'),
(2020, 'Innovation in Code', 'CSS Design Awards', 'https://cssdesignawards.com');

INSERT INTO `benefits` (`title`, `icon`, `description`) VALUES
('Creative Excellence', 'icon-creative', 'Delivering visually stunning and highly creative solutions that capture attention and tell a story.'),
('On-Time Delivery', 'icon-clock', 'A proven track record of managing projects efficiently and delivering high-quality work on schedule.'),
('Pixel-Perfect Code', 'icon-code', 'Clean, semantic, and maintainable code that adheres to the highest industry standards.'),
('Collaborative Spirit', 'icon-users', 'Working closely with clients and teams to turn a shared vision into a tangible, successful product.');

INSERT INTO `messages` (`name`, `email`, `message`) VALUES
('John Doe', 'john.doe@example.com', 'This is a test message. I would love to collaborate on a project!'),
('Jane Smith', 'jane.smith@example.com', 'Inquired about your availability for a new freelance opportunity.');
