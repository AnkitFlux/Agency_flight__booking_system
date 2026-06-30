

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



CREATE TABLE `agency` (
  `aid` int NOT NULL,
  `aname` varchar(100) NOT NULL,
  `acity` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;




CREATE TABLE `booking` (
  `pid` int NOT NULL,
  `aid` int DEFAULT NULL,
  `fid` int DEFAULT NULL,
  `fdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `flight` (
  `fid` int NOT NULL,
  `fdate` date NOT NULL,
  `departure_time` time NOT NULL,
  `src` varchar(100) NOT NULL,
  `dest` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE `passenger` (
  `pid` int NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pgender` varchar(10) NOT NULL,
  `pcity` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


ALTER TABLE `agency`
  ADD PRIMARY KEY (`aid`);


ALTER TABLE `booking`
  ADD KEY `aid` (`aid`),
  ADD KEY `fid` (`fid`),
  ADD KEY `pid` (`pid`);

ALTER TABLE `flight`
  ADD PRIMARY KEY (`fid`);

ALTER TABLE `passenger`
  ADD PRIMARY KEY (`pid`);


ALTER TABLE `agency`
  MODIFY `aid` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `flight`
  MODIFY `fid` int NOT NULL AUTO_INCREMENT;


ALTER TABLE `passenger`
  MODIFY `pid` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`pid`) REFERENCES `passenger` (`pid`),
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`aid`) REFERENCES `agency` (`aid`),
  ADD CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`fid`) REFERENCES `flight` (`fid`);
COMMIT;
