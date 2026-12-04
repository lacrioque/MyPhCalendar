CREATE TABLE Holiday (
  id INT PRIMARY KEY AUTO_INCREMENT,
  calendar_id INT NOT NULL,
  name VARCHAR(255) NOT NULL,
  date DATE NOT NULL,
  country VARCHAR(255),
  FOREIGN KEY (calendar_id) REFERENCES Calendar(id)
);
