CREATE TABLE Appointment (
  id INT PRIMARY KEY AUTO_INCREMENT,
  calendar_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  start DATETIME NOT NULL,
  end DATETIME NOT NULL,
  FOREIGN KEY (calendar_id) REFERENCES Calendar(id)
);
