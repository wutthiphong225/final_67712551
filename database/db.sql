CREATE DATABASE IF NOT EXISTS final_db_67712551 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE final_db_67712551;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS members;
CREATE TABLE members (
  id INT NOT NULL AUTO_INCREMENT,
  member_id VARCHAR(20) NOT NULL,
  fullname VARCHAR(150) NOT NULL,
  faculty VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO members (member_id, fullname, faculty) VALUES
  ('41970334', 'อ.กรศักน์ อินทามฤกุล', 'คณะเทคโนโลยีสารสนเทศ'),
  ('41970389', 'อ.สิทธิพงษ์ พุทธวงษ์', 'คณะเทคโนโลยีสารสนเทศ');

