CREATE DATABASE IF NOT EXISTS student_mgm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_mgm;

-- Matches the supplied students_data.sql table structure.
CREATE TABLE IF NOT EXISTS students_data (
  id INT(11) NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  course VARCHAR(100) NOT NULL,
  gender VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  mysqlTime TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP(),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Matches the supplied admin (1).sql table structure.
CREATE TABLE IF NOT EXISTS admin (
  adminid INT(11) NOT NULL AUTO_INCREMENT,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  PRIMARY KEY (adminid)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
