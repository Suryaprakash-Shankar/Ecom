ALTER TABLE users
ADD COLUMN status ENUM('Active','Blocked') DEFAULT 'Active';